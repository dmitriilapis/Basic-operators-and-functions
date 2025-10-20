<?php

$name = "Петр";
$surname = "Иванов";
$patronymic = "Израилевич";

$fullname = "Полное имя: " . ucfirst($name) ." ". ucfirst($patronymic) ." ". ucfirst($surname) . "<br />";
$surnameAndInitials = "Фамилия и инициалы: " . ucfirst($surname) ." ". mb_substr(ucfirst($name), 0, 1) .". ". mb_substr(ucfirst($patronymic), 0, 1) . ".<br />";
$fio = 'Аббревиатура: ' . mb_substr(ucfirst($surname), 0, 1) . mb_substr(ucfirst($name), 0, 1) . mb_substr(ucfirst($patronymic), 0, 1) . ".<br />";
echo($fullname);
echo($surnameAndInitials);
echo($fio);