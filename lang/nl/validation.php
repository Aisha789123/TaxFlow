<?php

// Only the rules this project uses. Missing keys fall back to the English Laravel messages.
return [

    'boolean' => ':Attribute moet ja of nee zijn.',
    'confirmed' => ':Attribute en de bevestiging komen niet overeen.',
    'current_password' => 'Het huidige wachtwoord is onjuist.',
    'date' => ':Attribute moet een geldige datum zijn.',
    'email' => 'Vul een geldig :attribute in.',
    'integer' => ':Attribute moet een heel getal zijn.',
    'max' => [
        'numeric' => ':Attribute mag maximaal :max zijn.',
        'string' => ':Attribute mag maximaal :max tekens bevatten.',
    ],
    'min' => [
        'numeric' => ':Attribute moet minimaal :min zijn.',
        'string' => ':Attribute moet minimaal :min tekens bevatten.',
    ],
    'numeric' => ':Attribute moet een getal zijn.',
    'required' => ':Attribute is verplicht.',
    'required_if' => ':Attribute is verplicht als :other :value is.',
    'string' => ':Attribute moet tekst zijn.',
    'unique' => ':Attribute is al in gebruik.',

    'custom' => [
        'partner_name' => [
            'required_if' => 'Vul de naam van uw partner in als u een partner heeft.',
        ],
    ],

    // The same names as the labels in the forms.
    'attributes' => [
        'name' => 'naam',
        'email' => 'e-mailadres',
        'password' => 'wachtwoord',
        'current_password' => 'huidig wachtwoord',
        'date_of_birth' => 'geboortedatum',
        'street' => 'straat',
        'house_number' => 'huisnummer',
        'postal_code' => 'postcode',
        'city' => 'plaats',
        'iban' => 'IBAN',
        'annual_income' => 'bruto jaarinkomen',
        'number_of_children' => 'aantal kinderen',
        'has_partner' => 'partner',
        'partner_name' => 'naam partner',
        'partner_date_of_birth' => 'geboortedatum partner',
        'partner_income' => 'jaarinkomen partner',
        'huur_bedrag' => 'maandelijkse huur',
        'verzekeraar' => 'zorgverzekeraar',
        'polisnummer' => 'polisnummer',
        'kinderen_in_opvang' => 'aantal kinderen in opvang',
        'opvang_kosten_per_maand' => 'opvangkosten per maand',
        'toelichting' => 'toelichting',
    ],

];
