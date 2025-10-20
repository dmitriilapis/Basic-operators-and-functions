<?php

echo "Введите имя: ";
$name = trim(fgets(STDIN));
echo "Введите фамилию: ";
$surname = trim(fgets(STDIN));
echo "Введите отчество: ";
$patronymic = trim(fgets(STDIN));

$fullname = "Полное имя: " . ucfirst($name) ." ". ucfirst($patronymic) ." ". ucfirst($surname) . "<br />";
$surnameAndInitials = "Фамилия и инициалы: " . ucfirst($surname) ." ". mb_substr(ucfirst($name), 0, 1) .". ". mb_substr(ucfirst($patronymic), 0, 1) . ".<br />";
$fio = 'Аббревиатура: ' . mb_substr(ucfirst($surname), 0, 1) . mb_substr(ucfirst($name), 0, 1) . mb_substr(ucfirst($patronymic), 0, 1) . ".<br />";
echo($fullname);
echo($surnameAndInitials);

echo($fio);
