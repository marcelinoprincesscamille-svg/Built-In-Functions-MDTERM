<!---
Princess Camille Marcelino
Built In Functions
6DWEB
JAN 15, 2026 ---->
<?php
$case='Fuel your energy with a perfectly brewed coffee.';
$nstr='Coffee and Conversations.';
$remstr='A yawn is a silent scream for caffeine.';
$rep='I love coffee. ';
$cfprice=[
    'Long Black'=> 100,
    'Iced Latte'=>170,
    'Spanish Latte'=>180,
    'Iced Caramel Latte'=>220
];
$numbr=122714.193120;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset='UTF-8'>
        <title>BUILT-IN Functions</title>
        <link rel='stylesheet' href='css/styles.css'>
    </head>
    <h1>The Coffee Bean:</h1>
    <h2>PHP String Built-in Functions</h2>
    <h3>Changing the Case of Characters</h3>
    <h4>String: <?= $case;?></h4>
    <table>
        <tr>
            <th>Category</th>
            <th>Built-in Function</th>
            <th>Output</th>
        </tr>
        <tr>
            <td>Lower Case</td>
            <td>strtolower()</td>
            <td><?= strtolower($case);?></td>
        </tr>
        <tr>
            <td>Upper Case</td>
            <td>strtoupper()</td>
            <td><?= strtoupper($case);?></td>
        </tr>
        <tr>
            <td>Capitalize</td>
            <td>ucwords()</td>
            <td><?=ucwords(strtolower($case));?></td>
        </tr>
    </table>
    <table>
        <h3>Counting Characters and Words</h3>
        <h4>String: <?= $nstr;?></h4>
        <tr>
            <th>Category</th>
            <th>Built-in Function</th>
            <th>Output</th>
        </tr>
        <tr>
            <td>Number of Characters</td>
            <td>strlen()</td>
            <td><?=strlen($nstr);?></td>
        </tr>
        <tr>
            <td>Number of Words</td>
            <td>str_word_count()</td>
            <td><?=str_word_count($nstr);?></td>
        </tr>
    </table>
    <table>
        <h3>Removing Characters</h3>
        <h4>String: <?= $remstr;?></h4>
        <tr>
            <th>Category</th>
            <th>Built-in Function</th>
            <th>Output</th>
        </tr>
        <tr>
            <td>Remove Whitespaces From Left</td>
            <td>ltrim()</td>
            <td><?=ltrim($remstr);?></td>
        </tr>
        <tr>
            <td>Remove Whitespace From Right</td>
            <td>rtrim()</td>
            <td><?= rtrim($remstr);?></td>
        </tr>
        <tr>
            <td>Remove Whitespace From Left & Right</td>
            <td>trim()</td>
            <td><?= trim($remstr);?></td>
        </tr>
    </table>
    <table>
        <h3>Replacing Characters</h3>
        <h4>String: <?= $remstr;?></h4>
        <h4>String: <?= $rep;?></h4>
        <tr>
            <th>Category</th>
            <th>Built-in Function</th>
            <th>Output</th>
        </tr>
        <tr>
            <td>String Replace</td>
            <td>str_replace()</td>
            <td><?= str_replace('yawn', 'bad day', $remstr);?> </td>
        </tr>
        <tr>
            <td>String Ireplace</td>
            <td>str_ireplace()</td>
            <td><?= str_ireplace('caffeine', 'coffee',$remstr);?> </td>
        </tr>
        <tr>
            <td>String Repeat</td>
            <td>str_repeat()</td>
            <td><?= str_repeat($rep, 3);?> </td>
        </tr>
    </table>
    <table>
    <h3>Other Built-In Functions</h3>
    <h4>Array: <?php foreach ($cfprice as $key => $val){
        echo $key.'='.$val.'<br>';}?></h4>
    <h4>Number: <?= $numbr;?></h4>
        <tr>
            <th>Category</th>
            <th>Built-in Function</th>
            <th>Output</th>
        </tr>
  <tr>
        <td>Check Array Key</td>
        <td>array_key_exists()</td>
        <td>
            <?= array_key_exists('Spanish Latte', $cfprice) ? 'True' : 'False'; ?>
        </td>
    </tr>

    <tr>
        <td>Search Array Value</td>
        <td>array_search()</td>
        <td>
            <?= array_search(100, $cfprice); ?>
        </td>
    </tr>

    <tr>
        <td>Check Value in Array</td>
        <td>in_array()</td>
        <td><?= in_array(80, $cfprice) ? 'True' : 'False'; ?>
        </td>
    </tr>

    <tr>
        <td>Count Array Items</td>
        <td>count()</td>
        <td><?= count($cfprice); ?></td>
    </tr>

    <tr>
        <td>Random Array Key</td>
        <td>array_rand()</td>
        <td><?= array_rand($cfprice); ?></td>
    </tr>

    <tr>
        <td>Round Half Up</td>
        <td>round( , PHP_ROUND_HALF_UP)</td>
        <td><?= round($numbr, 2, PHP_ROUND_HALF_UP); ?></td>
    </tr>

    <tr>
        <td>Round Half Down</td>
        <td>round( , PHP_ROUND_HALF_DOWN)</td>
        <td><?= round($numbr, 4, PHP_ROUND_HALF_DOWN); ?></td>
    </tr>

    <tr>
        <td>Round Half Even</td>
        <td>round( , PHP_ROUND_HALF_EVEN)</td>
        <td><?= round($numbr, 3, PHP_ROUND_HALF_EVEN); ?> </td>
    </tr>

    <tr>
        <td>Round Half Odd</td>
        <td>round( , PHP_ROUND_HALF_ODD)</td>
        <td><?= round($numbr, 2, PHP_ROUND_HALF_ODD); ?></td>
    </tr>

    <tr>
        <td>Number Formatting</td>
        <td>number_format()</td>
        <td><?= number_format(1234567.891, 2, '.', ','); ?></td>
    </tr>
</table>
<footer>
    <p>&copy Princess Camille Marcelino || 2026</p>
</footer>
</html>