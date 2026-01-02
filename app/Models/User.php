<?php

namespace App\Models;

use App\Models\Mark;
use App\Models\StudentParentInfo;
use App\Models\StudentAcademicInfo;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Promotion;


class User extends Authenticatable
{
    use HasRoles, HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'gender',
        'nationality', 'phone', 'address', 'address2', 'city',
        'zip', 'photo', 'birthday', 'religion', 'blood_type', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * دالة التحقق من الرتبة المضافة لتعمل مع شروط الواجهة
     */
    public function hasRole($role)
    {
        return strtolower($this->role) === strtolower($role);
    }

    public function parent_info()
    {
        return $this->hasOne(StudentParentInfo::class, 'student_id', 'id');
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class, 'student_id', 'id');
    }

    public function promotion()
    {
        return $this->hasOne(Promotion::class, 'student_id', 'id')->latestOfMany();
    }

    public function academic_info()
    {
        return $this->hasOne(StudentAcademicInfo::class, 'student_id', 'id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class, 'student_id', 'id');
    }

    public function teacherCourses()
    {
        return $this->hasMany(\App\Models\AssignedTeacher::class, 'teacher_id');
    }
}
