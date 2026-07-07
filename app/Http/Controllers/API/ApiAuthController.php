<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use app\Models\user;
use Exception;

class ApiAuthController extends Controller
{
    public function regiester(Request $req){
        try{
            $req->validate([
                'name'=> 'required|string',
                'email'=> 'required|email|unique:users,email',
                'password'=> 'required|string',
                'Cpassword'=> 'reuired|string|same:password|min:9'
            ],
            [
                'name.required'=> 'Name is required',
                'email.required'=> 'Email is required',
                'email.email'=> 'Please enter valide email address',
                'email.unique'=> 'Email already exists',
                'password.required'=> 'Password is required',
                'Cpassword.required'=> 'Confirm password is required',
                'Cpassword.same'=> 'Confirm password and password must be same',
                'Cpassword.min'=> 'Confirm password must be at least 9 characters',
            ]);

            $name= $req->name;
            $email= $req->email;
            $password= $req->password;

            $regiester = new user();
            $regiester->name=$name;
            $regiester->email=$email;
            $regiester->password=Hash::make($password);
            $regiester->save();
            if($regiester){
                return responce()->json([
                    'status'=> true,
                    'massege'=> 'Regiester successfuly'
                ]);
            }
            else{
                return responce()->json([
                    'status'=> false,
                    'massege'=> 'Regiester failed'
                ]);
            }
        }
        catch(Exception $e){
            return responce()->json([
                'status'=> false,
                'massege'=> $e->getMassege()
            ]);
        }
    }

    public function login(Request $req){
        try{
            $req->validate([
                'email'=> 'required|email',
                'password'=> 'required|string'
            ],
            [
                'email.required'=> 'Email is required',
                'password.required'=> 'Password is required',
                'email.email'=> 'Please enter valide email address'
            ]);

            $email= $req->email;
            $password= $req->password;
            $user= user::where('email',$email)->first();
            if($user){
                if(Hash::check($password,$user->password)){
                    $token= $user->createToken('auth_token')->plainTextToken;
                    return responce()->json([
                        'status' => true,
                        'massege'=> 'Login Successfully',
                        'data'=> $user
                    ]);
                }
                else{
                    return responce()->json([
                        'status'=> false,
                        'massege'=> 'Password is incorrect'
                    ]);
                }
            }
            else{
                return responce()->json([
                    'status'=> false,
                    'massege'=> 'Email not found'
                ]);
            }
        }
        catch(Exception $e){
            return responce()->json([
                'status'=> false,
                'massege'=> $e->getMassege()
            ]);
        }
    }
}

