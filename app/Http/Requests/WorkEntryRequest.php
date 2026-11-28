<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->hasRole([
                User::ROLE_ADMIN,
                User::ROLE_SUPERVISOR,
            ]);
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', User::ROLE_EMPLOYEE),
                Rule::unique('work_entries', 'user_id')
                    ->where(fn ($query) => $query->where(
                        'work_date',
                        $this->input('work_date')
                    )),
            ],

            'work_date' => [
                'required',
                'date',
            ],

            'hours' => [
                'required',
                'numeric',
                'decimal:0,2',
                'between:0.01,24',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Wybierz pracownika.',
            'user_id.exists' => 'Wybrany użytkownik nie jest pracownikiem.',
            'user_id.unique' => 'Ten pracownik ma już wpis godzin pracy w tym dniu.',

            'work_date.required' => 'Podaj datę pracy.',
            'work_date.date' => 'Podana data jest nieprawidłowa.',

            'hours.required' => 'Podaj liczbę przepracowanych godzin.',
            'hours.numeric' => 'Liczba godzin musi być wartością liczbową.',
            'hours.decimal' => 'Liczba godzin może mieć maksymalnie dwa miejsca po przecinku.',
            'hours.between' => 'Liczba godzin musi wynosić od 0,01 do 24.',
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'pracownik',
            'work_date' => 'data pracy',
            'hours' => 'liczba godzin',
        ];
    }
}