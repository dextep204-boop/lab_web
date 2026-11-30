
// Завдання 5
$symvol = "м";

switch ($symvol) {
    case "а":
    case "о":
    case "у":
    case "е":
    case "и":
    case "і":
    case "ї":
    case "є":
    case "ю":
    case "я":
        $vidpovid = "голосна";
        break;
    default:
        $vidpovid = "приголосна";
}

echo "Буква '" . $symvol . "' - " . $vidpovid;
?>
