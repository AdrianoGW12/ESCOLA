<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
// use Illuminate\Support\Facades\Auth;
// use Symfony\Polyfill\Uuid\Uuid;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validateWithBag('cadastro', [
            'nome' => 'required',
            'email' => 'required|email|unique:usuarios,email',
            'telefone' => 'required',
            'senha' => 'required|min:6'
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'telefone.required' => 'O telefone é obrigatório.',
            'senha.required' => 'A senha é obrigatória.',
            'senha.min' => 'A senha precisa ter no mínimo 6 caracteres.'
        ]);

        Usuario::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'senha' => Hash::make($request->senha)
        ]);

        return redirect()->route('login')->with('success', 'Conta criada com sucesso!');
    }

    public function autenticacao(Request $request)
    {
        $request->validateWithBag('login', [
            'email' => 'required|email',
            'senha' => 'required'
        ], [
            'email.required' => 'O e-mail é obrigatório.',
            'senha.required' => 'A senha é obrigatória.'
        ]);

        if (
            $request->email === 'admin@email.com' &&
            $request->senha === '123456'
        ) {

            $request->session()->put('usuario', [
                'nome' => 'Administrador',
                'email' => 'admin@email.com'
            ]);

            return redirect()->route('dashAdmin');
        }

        $user = Usuario::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('errorLogin', 'E-mail não encontrado.');
        }

        $isAuthenticate = Hash::check($request->senha, $user->senha);

        if ($isAuthenticate) {
            $request->session()->put('usuario', [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email
            ]);
            return redirect()->route('dashResponsavel');
        }

        return redirect()->back()->with('errorLogin', 'Senha Incorreta.');
    }

    public function logout(Request $request)
    {
        // Auth::logout();

        // $request->session()->invalidate();

        // $request->session()->regenerateToken();

        // return redirect()->route('home');

        $request->session()->forget('usuario');

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //

    }
}
