<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Request;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Profile;

class Form extends Component
{

    public $name;
    public $email;
    public $phone;
    public $password;
    public $re_password;


    protected $rules = ([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'confirmed'],
        'phone' => ['required', 'min:10']
    ]);

    public function render()
    {
        return view('livewire.form');
    }


    public function register()
    {

        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'phone_number' => $this->phone,
        ]);

        $profile = Profile::with('user')->create([
            'information' => 'But Some Information Here',
            'image_header' => asset('Front/img/header-1.jpg'),
            'user_id' => $user->max('id'),
        ]);

        $this->emit('registerUser');
    }
}
