<?php
namespace App\Services;

use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class InquiryService
{
    public function getAll()
    {
        $user = Auth::user();
        
        if ($user->role->name === 'admin') {
            return Inquiry::with(['user', 'property'])->latest()->paginate(10);
        }
        
        if ($user->role->name === 'agent') {
            $propertyIds = Property::where('agent_id', $user->id)->pluck('id');
            return Inquiry::whereIn('property_id', $propertyIds)
                ->with(['user', 'property'])
                ->latest()
                ->paginate(10);
        }
        
        return Inquiry::where('user_id', $user->id)
            ->with(['user', 'property'])
            ->latest()
            ->paginate(10);
    }

    public function getMyInquiries()
    {
        $user = Auth::user();
        return Inquiry::where('user_id', $user->id)
            ->with(['property'])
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

        $data['user_id'] = $user->id;
        $data['status'] = 'pending';
        
        $inquiry = Inquiry::create($data);
        return $inquiry->load(['user', 'property']);
    }

    public function find(int $id)
    {
        $inquiry = Inquiry::with(['user', 'property'])->find($id);
        
        if (!$inquiry) {
            throw new \App\Exceptions\AppException('Inquiry not found', 404);
        }
        
        $user = Auth::user();
        
        if ($user->role->name === 'admin') {
            return $inquiry;
        }
        
        if ($user->role->name === 'agent') {
            $property = Property::where('agent_id', $user->id)->pluck('id')->toArray();
            if (!in_array($inquiry->property_id, $property)) {
                throw new \App\Exceptions\AppException('Unauthorized', 403);
            }
            return $inquiry;
        }
        
        if ($inquiry->user_id !== $user->id) {
            throw new \App\Exceptions\AppException('Unauthorized', 403);
        }
        
        return $inquiry;
    }

    public function update(int $id, array $data)
    {
        $inquiry = Inquiry::find($id);
        
        if (!$inquiry) {
            throw new \App\Exceptions\AppException('Inquiry not found', 404);
        }
        
        $user = Auth::user();
        
        if ($inquiry->user_id !== $user->id) {
            throw new \App\Exceptions\AppException('Unauthorized to update this inquiry', 403);
        }
        
        if ($inquiry->status !== 'pending') {
            throw new \App\Exceptions\AppException('Can only update pending inquiries', 400);
        }
        
        $inquiry->update($data);
        return $inquiry->load(['user', 'property']);
    }

    public function respond(int $id, array $data)
    {
        $inquiry = Inquiry::find($id);
        
        if (!$inquiry) {
            throw new \App\Exceptions\AppException('Inquiry not found', 404);
        }
        
        $user = Auth::user();
        
        $property = Property::where('id', $inquiry->property_id)
            ->where('agent_id', $user->id)
            ->first();
        
        if (!$property && $user->role->name !== 'admin') {
            throw new \App\Exceptions\AppException('Unauthorized to respond to this inquiry', 403);
        }
        
        $inquiry->update($data);
        
        if (isset($data['status'])) {
            $inquiry->status = $data['status'];
        } else {
            $inquiry->status = 'replied';
        }
        $inquiry->save();
        
        return $inquiry->load(['user', 'property']);
    }

    public function delete(int $id)
    {
        $inquiry = Inquiry::find($id);
        
        if (!$inquiry) {
            throw new \App\Exceptions\AppException('Inquiry not found', 404);
        }
        
        $user = Auth::user();
        
        if ($user->role->name !== 'admin' && $inquiry->user_id !== $user->id) {
            throw new \App\Exceptions\AppException('Unauthorized to delete this inquiry', 403);
        }
        
        if ($inquiry->status !== 'pending') {
            throw new \App\Exceptions\AppException('Can only delete pending inquiries', 400);
        }
        
        $inquiry->delete();
        return $inquiry;
    }
}