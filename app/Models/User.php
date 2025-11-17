<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'người_dùng'; // tên bảng đúng với DB của bạn
    protected $primaryKey = 'id'; // hoặc tên cột khóa chính trong bảng, nếu không phải 'id' thì sửa lại
    public $timestamps = false; // bỏ nếu bảng không có created_at/updated_at
    protected $guarded = []; // dùng nếu muốn cho phép tất cả field
}