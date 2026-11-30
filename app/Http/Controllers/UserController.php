<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\User;
use App\Services\Operations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Image;

class UserController extends Controller
{

    public function adminRestore($id)
    {
        User::withTrashed()->findOrFail(Operations::decryptId($id))->restore();
        return redirect()->route('admin_dashboard')->with('success', 'Usuário restaurado.');
    }

    public function adminDelete($id)
    {
        User::findOrFail(Operations::decryptId($id))->delete();
        return redirect()->route('admin_dashboard')->with('success', 'Usuário deletado.');
    }

    public function adminForceDelete($id)
    {
        User::withTrashed()->findOrFail(Operations::decryptId($id))->forceDelete();
        return redirect()->route('admin_dashboard')->with('success', 'Usuário deletado permanentemente.');
    }

    public function adminEditUser($id)
    {
        $user = User::withTrashed()->findOrFail(Operations::decryptId($id));
        $subjects = Subject::all();

        return view('cadastro-usuario', ['editUser' => $user, 'subjects' => $subjects]);
    }

    public function adminEditUserSubmit(Request $request, $id)
    {
        $request->validate([
            'text_email' => 'required|email|max:200',
            'text_name' => 'required|min:3|max:50',
            'text_password' => 'nullable|min:6',
            'subject_ids'   => 'nullable|array',
            'subject_ids.*' => [Rule::exists('subjects', 'id')->whereNull('deleted_at')],
        ]);

        $user             = User::withTrashed()->findOrFail(Operations::decryptId($id));
        $user->email      = $request->text_email;
        $user->name       = $request->text_name;
        $user->permission = $request->text_permission ?? $user->permission;

        if ($request->filled('text_password')) {
            $user->password = bcrypt($request->text_password);
        }

        $user->save();

        // só admin (professor) leciona: sincroniza as matérias marcadas (n:n, tabela teach)
        $user->subjects()->sync(
            $user->permission === 'admin' ? $request->input('subject_ids', []) : []
        );

        return redirect()->route('admin_dashboard')->with('success', 'Usuário atualizado.');
    }

    public function profile() {
        return view("perfil-usuario");
    }

    public function profileImageSubmit(Request $request) {

        $request->validate([
            "profile_image" => "required|max:2048"
        ],[
            "profile_image.required" => "O envio de uma imagem é obrigatório.",
            "profile_image.max" > "A imagem deve ser no máximo :max."
        ]);

        $user = User::find(session()->get("user.id"));

        if ($request->hasFile("profile_image")) {
            $image = $request->image("profile_image")->cover(150, 150)->toWebp();
            $imagePath = $image->store('uploaded/user_profile', "public");
            $user->image = $imagePath;
        }

        Operations::updateSession($user);
        return view("perfil-usuario");
    }

    public function profileSubmit(Request $request) {
        
        $user = User::find(session()->get("user.id"));

        $request->validate([
            'text_email' => 'required|min:6|max:200|email',
            'text_name' => 'required|min:3|max:50',
            'text_password' => "nullable|min:6",
        ], [
            'text_email.required' => 'O e-mail é obrigatório.',
            'text_email.min' => 'O email deve ter pelo menos :min caracteres.',
            'text_email.email' => 'O campo de e-mail deve conter um endereço válido.',
            'text_name.required' => 'O nome e sobrenome são obrigatórios.',
            'text_name.min' => 'O nome e sobrenome devem ter pelo menos :min caracteres.',
            'text_name.max' => 'O nome e sobrenome devem ter no máximo :max caracteres.',
            'text_password.min' => 'A senha deve ter no mínimo :min caracteres.',
        ]);

        $user->name = $request->text_name;
        $user->email = $request->text_email;

        if ($request->filled('text_password')) {
            $user->password = bcrypt($request->text_password);
        }
        
        $user->save();

        return redirect()->route('profile')->with('success', 'Usuário atualizado.');
    }

    function deleteAccount() {
        $userToDelete = User::find(session()->get("user.id"));
        $userToDelete->delete();
        return redirect()->route("logout");
    }
}
