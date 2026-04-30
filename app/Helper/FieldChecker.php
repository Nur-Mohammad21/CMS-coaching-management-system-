<?php 

namespace App\Helpers;

class FieldChecker
{
    public static function hasEmptyFields($user, $fields)
    {
        foreach ($fields as $field) {
            if (empty($user->$field)) {
                return true;
            }
        }
        return false;
    }
}