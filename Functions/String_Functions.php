<!--
    Name: Lansangan, Justine O.
    Section: WD-203
    Date: January 15, 2026
-->

<?php
$school = "HOLY ANGEL UNIVERSITY";
$name = "Justine Lansangan";
$path = "   / kyle/justine /   ";
$sentence = "Always believe in your own capabilities";
$utfText = "I love ₱ and € symbols";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP String Built-in Functions</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Build-In Functions</h1>
<h2>Changing the Case of Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Lowercase</td>
        <td><?= strtolower($school); ?></td>
    </tr>
    <tr>
        <td>Uppercase</td>
        <td><?= strtoupper($school); ?></td>
    </tr>
    <tr>
        <td>Capitalize</td>
        <td><?= ucwords(strtolower($school)); ?></td>
    </tr>
</table>

<h2>Counting Characters and Words</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Number of Characters</td>
        <td><?= strlen($name); ?></td>
    </tr>
    <tr>
        <td>Number of Words</td>
        <td><?= str_word_count($name); ?></td>
    </tr>
</table>

<h2>Removing and Replacing Characters</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Remove whitespaces from left</td>
        <td>/<?= ltrim($path); ?>/</td>
    </tr>
    <tr>
        <td>Remove whitespaces from right</td>
        <td>/<?= rtrim($path); ?>/</td>
    </tr>
    <tr>
        <td>Remove whitespace from left and right</td>
        <td>/<?= trim($path); ?>/</td>
    </tr>
    <tr>
        <td>String replace</td>
        <td><?= str_replace("kyle", "student", $path); ?></td>
    </tr>
    <tr>
        <td>String ireplace</td>
        <td><?= str_ireplace("JUSTINE", "user", $path); ?></td>
    </tr>
    <tr>
        <td>String Repeat</td>
        <td><?= str_repeat("PHP ", 3); ?></td>
    </tr>
</table>

<h2>Other Built-in String Functions</h2>
<table>
    <tr>
        <th>Function</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>substr()</td>
        <td><?= substr($sentence, 0, 10); ?></td>
    </tr>
    <tr>
        <td>strpos()</td>
        <td><?= strpos($sentence, "believe"); ?></td>
    </tr>
    <tr>
        <td>str_contains()</td>
        <td><?= str_contains($sentence, "believe") ? "True" : "False"; ?></td>
    </tr>
    <tr>
        <td>str_starts_with()</td>
        <td><?= str_starts_with($sentence, "Always") ? "True" : "False"; ?></td>
    </tr>
    <tr>
        <td>str_ends_with()</td>
        <td><?= str_ends_with($sentence, "capabilities") ? "True" : "False"; ?></td>
    </tr>
    <tr>
        <td>explode()</td>
        <td><?= implode(", ", explode(" ", $sentence)); ?></td>
    </tr>
    <tr>
        <td>implode()</td>
        <td><?= implode(" | ", ["PHP", "HTML", "CSS", "SQL"]); ?></td>
    </tr>
    <tr>
        <td>htmlspecialchars()</td>
        <td><?= htmlspecialchars("<h1>Hello</h1>"); ?></td>
    </tr>
    <tr>
        <td>mb_strlen()</td>
        <td><?= mb_strlen($utfText); ?></td>
    </tr>
</table>

</body>
</html>
