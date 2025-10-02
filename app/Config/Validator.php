<?php
namespace App\Config;

class Validator
{
    protected $errors = [];

    public function validate(array $data, array $rules)
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $rulesArr = explode('|', $ruleString);

            foreach ($rulesArr as $rule) {
                if ($rule === 'required' && (!isset($data[$field]) || $data[$field] === '')) {
                    $this->errors[$field][] = 'Campo obrigatório';
                }

                if (strpos($rule, 'email') !== false && isset($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = 'Formato de email inválido';
                }

                if (strpos($rule, 'min:') === 0) {
                    $min = (int)substr($rule, 4);
                    if (isset($data[$field]) && strlen($data[$field]) < $min) {
                        $this->errors[$field][] = "Mínimo de $min caracteres";
                    }
                }
            }
        }

        return empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }
}
