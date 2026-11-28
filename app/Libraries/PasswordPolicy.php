<?php

namespace App\Libraries;

class PasswordPolicy
{
    public static function rules(): array
    {
        return [
            'label' => 'Password',
            'rules' => [
                'required',
                'min_length[8]',
                'regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).+$/]',
            ],
            'errors' => [
                'required' => 'Password is required.',
                'min_length' => 'Password must be at least 8 characters.',
                'regex_match' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
            ],
        ];
    }
}
