<?php

function formatIndonesianDate($date)
    {
        // Set locale to Indonesian
        \Carbon\Carbon::setLocale('id');

        // Create a Carbon instance from the date
        $carbonDate = \Carbon\Carbon::parse($date);

        // Format the date
        return $carbonDate->translatedFormat('j F Y');
    }