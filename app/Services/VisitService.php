<?php
namespace App\Services;

use App\Models\Property;
use App\Models\PropertyVisit;
use Illuminate\Support\Facades\Auth;

class VisitService
{
    const MAX_VISITS_PER_SLOT = 3;
    const MAX_VISITS_PER_DAY = 5;

    public function getAll()
    {
        $user = Auth::user();
        
        if ($user->role->name === 'admin') {
            return PropertyVisit::with(['user', 'property', 'agent'])->latest()->paginate(10);
        }
        
        if ($user->role->name === 'agent') {
            $propertyIds = Property::where('agent_id', $user->id)->pluck('id');
            return PropertyVisit::whereIn('property_id', $propertyIds)
                ->with(['user', 'property', 'agent'])
                ->latest()
                ->paginate(10);
        }
        
        return PropertyVisit::where('user_id', $user->id)
            ->with(['user', 'property', 'agent'])
            ->latest()
            ->paginate(10);
    }

    public function getMyVisits()
    {
        $user = Auth::user();
        return PropertyVisit::where('user_id', $user->id)
            ->with(['property', 'agent'])
            ->latest()
            ->paginate(10);
    }

    public function create(array $data)
    {
        $user = Auth::user();
        
        $property = Property::find($data['property_id']);
        if (!$property) {
            throw new \App\Exceptions\AppException('Property not found', 404);
        }

        $this->checkConflicts($data['property_id'], $data['visit_date'], $data['start_time'], $data['end_time'], $property->agent_id);

        $data['user_id'] = $user->id;
        $data['agent_id'] = $property->agent_id;
        $data['status'] = 'pending';
        
        $visit = PropertyVisit::create($data);
        return $visit->load(['user', 'property', 'agent']);
    }

    public function find(int $id)
    {
        $visit = PropertyVisit::with(['user', 'property', 'agent'])->find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        if ($user->role->name === 'admin') {
            return $visit;
        }
        
        if ($user->role->name === 'agent') {
            $property = Property::where('agent_id', $user->id)->pluck('id')->toArray();
            if (!in_array($visit->property_id, $property)) {
                throw new \App\Exceptions\AppException('Unauthorized', 403);
            }
            return $visit;
        }
        
        if ($visit->user_id !== $user->id) {
            throw new \App\Exceptions\AppException('Unauthorized', 403);
        }
        
        return $visit;
    }

    public function update(int $id, array $data)
    {
        $visit = PropertyVisit::find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        if ($visit->user_id !== $user->id) {
            throw new \App\Exceptions\AppException('Unauthorized to update this visit', 403);
        }
        
        if ($visit->status !== 'pending') {
            throw new \App\Exceptions\AppException('Can only update pending visits', 400);
        }

        if (isset($data['start_time']) || isset($data['end_time'])) {
            $checkData = [
                'visit_date' => $data['visit_date'] ?? $visit->visit_date,
                'start_time' => $data['start_time'] ?? $visit->start_time,
                'end_time' => $data['end_time'] ?? $visit->end_time,
                'property_id' => $visit->property_id,
            ];
            $property = Property::find($visit->property_id);
            $this->checkConflicts($checkData['property_id'], $checkData['visit_date'], $checkData['start_time'], $checkData['end_time'], $property->agent_id, $id);
        }
        
        $visit->update($data);
        return $visit->load(['user', 'property', 'agent']);
    }

    public function approve(int $id, array $data)
    {
        $visit = PropertyVisit::find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        $property = Property::where('id', $visit->property_id)
            ->where('agent_id', $user->id)
            ->first();
        
        if (!$property && $user->role->name !== 'admin') {
            throw new \App\Exceptions\AppException('Unauthorized to approve this visit', 403);
        }
        
        $visit->status = 'approved';
        if (isset($data['note'])) {
            $visit->note = $data['note'];
        }
        $visit->save();
        
        return $visit->load(['user', 'property', 'agent']);
    }

    public function reject(int $id, array $data)
    {
        $visit = PropertyVisit::find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        $property = Property::where('id', $visit->property_id)
            ->where('agent_id', $user->id)
            ->first();
        
        if (!$property && $user->role->name !== 'admin') {
            throw new \App\Exceptions\AppException('Unauthorized to reject this visit', 403);
        }
        
        $visit->status = 'rejected';
        if (isset($data['note'])) {
            $visit->note = $data['note'];
        }
        $visit->save();
        
        return $visit->load(['user', 'property', 'agent']);
    }

    public function propose(int $id, array $data)
    {
        $visit = PropertyVisit::find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        $property = Property::where('id', $visit->property_id)
            ->where('agent_id', $user->id)
            ->first();
        
        if (!$property && $user->role->name !== 'admin') {
            throw new \App\Exceptions\AppException('Unauthorized to propose alternative for this visit', 403);
        }

        if (empty($data['note'])) {
            throw new \App\Exceptions\AppException('Note is required when proposing alternative time', 400);
        }

        $visit->status = 'proposed';
        $visit->note = $data['note'] . "\n\n" . ($visit->note ? "Original note: " . $visit->note : "");
        $visit->save();
        
        return $visit->load(['user', 'property', 'agent']);
    }

    public function complete(int $id)
    {
        $visit = PropertyVisit::find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        $property = Property::where('id', $visit->property_id)
            ->where('agent_id', $user->id)
            ->first();
        
        if (!$property && $user->role->name !== 'admin') {
            throw new \App\Exceptions\AppException('Unauthorized to complete this visit', 403);
        }
        
        $visit->status = 'completed';
        $visit->save();
        
        return $visit->load(['user', 'property', 'agent']);
    }

    public function cancel(int $id)
    {
        $visit = PropertyVisit::find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        if ($user->role->name !== 'admin' && $visit->user_id !== $user->id) {
            throw new \App\Exceptions\AppException('Unauthorized to cancel this visit', 403);
        }
        
        if ($visit->status === 'completed' || $visit->status === 'cancelled') {
            throw new \App\Exceptions\AppException('Cannot cancel this visit', 400);
        }
        
        $visit->status = 'cancelled';
        $visit->save();
        
        return $visit->load(['user', 'property', 'agent']);
    }

    public function delete(int $id)
    {
        $visit = PropertyVisit::find($id);
        
        if (!$visit) {
            throw new \App\Exceptions\AppException('Visit not found', 404);
        }
        
        $user = Auth::user();
        
        if ($user->role->name !== 'admin' && $visit->user_id !== $user->id) {
            throw new \App\Exceptions\AppException('Unauthorized to delete this visit', 403);
        }
        
        if ($visit->status !== 'pending') {
            throw new \App\Exceptions\AppException('Can only delete pending visits', 400);
        }
        
        $visit->delete();
        return $visit;
    }

    private function checkConflicts(int $propertyId, string $visitDate, string $startTime, string $endTime, int $agentId, ?int $excludeId = null)
    {
        $activeStatuses = ['pending', 'approved', 'proposed'];

        $query = PropertyVisit::where('visit_date', $visitDate)
            ->whereIn('status', $activeStatuses)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where(function ($q2) use ($startTime, $endTime) {
                    $q2->where('start_time', '<', $endTime)
                       ->where('end_time', '>', $startTime);
                });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $agentConflict = (clone $query)
            ->where('agent_id', $agentId)
            ->count();

        if ($agentConflict > 0) {
            throw new \App\Exceptions\AppException('Agent has another visit at this time. Please choose a different time.', 400);
        }

        $propertySlotCount = (clone $query)
            ->where('property_id', $propertyId)
            ->count();

        if ($propertySlotCount >= self::MAX_VISITS_PER_SLOT) {
            throw new \App\Exceptions\AppException('This time slot is fully booked (' . self::MAX_VISITS_PER_SLOT . ' visitors max). Please choose a different time.', 400);
        }

        $dayCount = PropertyVisit::where('visit_date', $visitDate)
            ->where('property_id', $propertyId)
            ->whereIn('status', $activeStatuses)
            ->count();

        if ($dayCount >= self::MAX_VISITS_PER_DAY) {
            throw new \App\Exceptions\AppException('This property has ' . self::MAX_VISITS_PER_DAY . ' visits scheduled for this date. Please choose a different date.', 400);
        }
    }
}