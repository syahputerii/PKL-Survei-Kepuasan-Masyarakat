<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Admin;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    /**
     * Test User model table name
     */
    public function test_user_model_uses_admin_table()
    {
        $user = new User();
        $this->assertEquals('admin', $user->getTable());
    }

    /**
     * Test User model primary key
     */
    public function test_user_model_primary_key()
    {
        $user = new User();
        $this->assertEquals('id_pengguna', $user->getKeyName());
    }

    /**
     * Test User model fillable attributes
     */
    public function test_user_model_fillable_attributes()
    {
        $user = new User();
        $fillable = [
            'nama_lengkap',
            'username',
            'email',
            'kata_sandi',
            'role',
            'status',
            'id_instansi',
        ];
        
        foreach ($fillable as $attribute) {
            $this->assertContains($attribute, $user->getFillable());
        }
    }

    /**
     * Test User model hidden attributes
     */
    public function test_user_model_hidden_attributes()
    {
        $user = new User();
        $hidden = ['kata_sandi', 'remember_token'];
        
        foreach ($hidden as $attribute) {
            $this->assertContains($attribute, $user->getHidden());
        }
    }

    /**
     * Test User model getAuthPassword method
     */
    public function test_user_get_auth_password_method()
    {
        $user = new User();
        $user->kata_sandi = 'password123';
        
        $this->assertEquals('password123', $user->getAuthPassword());
    }

    /**
     * Test User model can be created with fillable data
     */
    public function test_user_model_can_fill_data()
    {
        $userData = [
            'nama_lengkap' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'kata_sandi' => 'secret',
            'role' => 'super_admin',
            'status' => 1,
            'id_instansi' => 1,
        ];

        $user = new User($userData);

        foreach ($userData as $key => $value) {
            $this->assertEquals($value, $user->$key);
        }
    }
}
