<?php

namespace App\Http\Services;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserService
{
    protected User $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    // عرض المستخدمين مع بحث وتصفح
    public function indexUser($search = null, $perPage = 10)
    {
        return $this->model->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
        })->paginate($perPage);
    }

    // إنشاء مستخدم
    public function storeUser(array $requestData)
    {
        try {
            $data = Arr::only($requestData, ['name','email','phone','password','address','role']);
            $data['password'] = Hash::make($data['password']);
            $data['user_add_id'] = Auth::id();

            $user = $this->model->create($data);

            return ['status'=>true,'message'=>'تم إنشاء المستخدم بنجاح','data'=>$user];
        } catch (\Exception $e) {
            Log::error('User creation failed: '.$e->getMessage());
            return ['status'=>false,'message'=>'حدث خطأ أثناء إنشاء المستخدم'];
        }
    }

    // جلب مستخدم واحد
    public function editUser($userId)
    {
        return $this->model->find($userId);
    }

    // تحديث مستخدم
    public function updateUser(array $requestData, $userId)
    {
        try {
            $user = $this->model->find($userId);
            if (!$user) return ['status'=>false,'message'=>'المستخدم غير موجود'];

            $data = Arr::only($requestData, ['name','email','phone','address','role']);
            if (!empty($requestData['password'])) {
                $data['password'] = Hash::make($requestData['password']);
            }

            $user->update($data);

            return ['status'=>true,'message'=>'تم تحديث بيانات المستخدم بنجاح','data'=>$user];
        } catch (\Exception $e) {
            Log::error('User update failed: '.$e->getMessage());
            return ['status'=>false,'message'=>'حدث خطأ أثناء التحديث'];
        }
    }

    // حذف مستخدم
    public function destroyUser($userId)
    {
        try {
            $user = $this->model->find($userId);
            if (!$user) return ['status'=>false,'message'=>'المستخدم غير موجود'];

            $user->delete();

            return ['status'=>true,'message'=>'تم حذف المستخدم بنجاح'];
        } catch (\Exception $e) {
            Log::error('User deletion failed: '.$e->getMessage());
            return ['status'=>false,'message'=>'حدث خطأ أثناء حذف المستخدم'];
        }
    }
}
