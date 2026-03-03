<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Services\CepService;
use App\Http\Requests\StoreCustomerRequest;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::where('active', true)->get();
        return view('customers.index', compact('customers'));
    }

    public function buscarCep(string $cep, CepService $cepService)
    {
        return response()->json($cepService->buscar($cep));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request, CepService $cepService)
    {
        $dadosCep = $cepService->buscar($request->cep);

        if (!$dadosCep) {
            return back()
                ->withErrors(['cep' => 'CEP inválido ou não encontrado'])
                ->withInput();
        }

        Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'cep' => preg_replace('/[^0-9]/', '', $request->cep),
            'logradouro' => $dadosCep['logradouro'],
            'numero' => $request->numero,
            'bairro' => $dadosCep['bairro'],
            'cidade' => $dadosCep['localidade'],
            'estado' => $dadosCep['uf'], // agora vem só UF, tipo SP
        ]);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Usuário criado com sucesso!');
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
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCustomerRequest $request, Customer $customer, CepService $cepService)
    {
        $dadosCep = $cepService->buscar($request->cep);

        if (!$dadosCep) {
            return back()
                ->withErrors(['cep' => 'CEP inválido ou não encontrado'])
                ->withInput();
        }

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'cep' => preg_replace('/[^0-9]/', '', $request->cep),
            'logradouro' => $dadosCep['logradouro'],
            'numero' => $request->numero,
            'bairro' => $dadosCep['bairro'],
            'cidade' => $dadosCep['localidade'],
            'estado' => $dadosCep['uf'],
        ]);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->update([
            'active' => false
        ]);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Usuário desativado com sucesso!');
    }
}
