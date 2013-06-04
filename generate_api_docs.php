<?php
/**
 * This script is designed to generate the `Openmix-API.md` file from the `api` 
 * directory for the Openmix application library.
 *
 * Usage:
 *  
 *  $ cd openmixapplib.wiki
 *  $ php generate_api_docs.php ../openmixapplib/apps/template/api/ >Openmix-API.rst
 */

$input_dir = $argv[1];

//generate_markdown(parse_php_file(file_get_contents($input_file_path)));
generate_markdown($input_dir);


/**
 * Generates a markdown file from the given tokens.
 */
function generate_markdown($input_dir) {
    // Print the header of the file
    $title = "Openmix API for PHP\n";
    print_underline("=", $title, "\n");
    print("Openmix API for PHP\n");
    print_underline("=", $title);

    // Grab all the PHP files in the given directory 
    $filenames = glob($input_dir . DIRECTORY_SEPARATOR . "*.php");
    // Put the filenames in alphabetical order
    sort($filenames);
    // Loop over the array of files outputting the docs as we go
    foreach ($filenames as $filename) {
        // Clean up any cruft on the filename
        $filename = realpath($filename);
        // Parse the tokens
        $objects = parse_tokens($filename, parse_php_file(file_get_contents($filename)));

        // Print this file's object contents to stdout
        // Print every object and it's contents
        foreach ($objects as $object) {
            print_object($object);
        }
    }

}

function print_underline($character, $value, $suffix = "\n\n") {
    print(str_repeat($character, strlen(trim($value))) . $suffix);
}

/**
 * Print an object to stdout.
 */
function print_object($object) {
    print($object["name"] . "\n");
    print_underline("=", $object["name"]);
    print($object["comment"] . "\n\n");

    $functions = $object["functions"];
    $consts = $object["consts"];

    if (count($functions) > 0) {
        $title = "Methods\n";
        print($title);
        print_underline("-", $title);
        foreach ($functions as $f) {
            $title = $f["name"] . "(" . implode(", ", $f["params"]) . ")\n";
            print($title);
            print_underline("^", $title);
            print($f["comment"] . "\n\n");
        }
    }

    if (count($consts) > 0) {
        $title = "Constants\n";
        print($title);
        print_underline("-", $title);
        foreach ($consts as $c) {
            $title = $c["name"] . "\n";
            print($title);
            print_underline("^", $title);
            print($c["comment"] . "\n\n");
        }
    }
}

/*
 * Note that this parser assumes that all consts and functions are contained 
 * within either an interface or class.
 */
function parse_tokens($filename, $tokens) {
    $current_token = array_shift($tokens);

    // $objects is a bit of a misnomer since it can represent an interface or a 
    // class.
    $objects = array();
    $current_object = NULL;
    $last_comment = "";

    while ($current_token != NULL) {
        $type = $current_token["type"];
        if ($type == "T_INTERFACE" || $type == "T_CLASS") {
            // Found a class or interface, treat it's name as a header and then 
            // output the most recent comment as it's content.
            $current_object = array("name" => parse_name($tokens),
                                    "comment" => $last_comment,
                                    "functions" => array(),
                                    "consts" => array());
            // Reset last_comment in case we reach a token of interest which
            // doesn't have it's own comment
            $last_comment = "";
            $objects[] = $current_object;
        }
        elseif ($type == "T_CONST") {
            // Found a constant, add it to the list.
            $current_object["consts"][] = array("name" => parse_name($tokens),
                "comment" => $last_comment);
            // Reset last_comment in case we reach a token of interest which
            // doesn't have it's own comment
            $last_comment = "";
            $objects[count($objects) - 1] = $current_object;
        }
        elseif ($type == "T_FUNCTION") {
            // Found a function, add it to the list.
            $current_object["functions"][] = array("name" => parse_name($tokens),
                                                   "params" => parse_parameters($tokens),
                                                   "comment" => $last_comment);
            // Reset last_comment in case we reach a token of interest which
            // doesn't have it's own comment
            $last_comment = "";
            $objects[count($objects) - 1] = $current_object;
        }
        elseif ($type == "T_DOC_COMMENT") {
            // Clean up and remember the most recent comment. It'll be used as 
            // the contents of the next T_INTERFACE, T_CLASS, T_FUNCTION, or
            // T_CONSTANT token.
            $last_comment = clean_comment($current_token["value"]);
        }
        // Move to the next token in the array
        $current_token = array_shift($tokens);
    }

    return $objects;
}

function parse_name($tokens) {
    // Move through $tokens until the first T_STRING token is found. This 
    // T_STRING token is the name to return.
    $current_token = array_shift($tokens);
    while ($current_token != NULL) {
        $type = $current_token["type"];
        if ($type == "T_STRING") {
            return $current_token["value"];
        }

        $current_token = array_shift($tokens);
    }
}

function parse_parameters($tokens) {
    // Assumes that the name of the function or method has already been pulled 
    // out of $tokens.
    // Move through $tokens appending all T_VARIABLEs to $params until ')' is 
    // reached. At this point return $params since it is the array of T_VARIABLEs 
    // for the function.
    $current_token = array_shift($tokens);

    $params = array();
    while ($current_token != NULL) {
        $type = $current_token["type"];
        $value = trim($current_token["value"]);
        if ($type == "string" && $value == ")") {
            return $params;
        }
        elseif ($type == "T_VARIABLE") {
            $params[] = $value;
        }

        $current_token = array_shift($tokens);
    }
}

function clean_comment($comment) {
    $lines = explode("\n", $comment);
    // Remove the first and last lines
    $lines = array_slice($lines, 1, -1);

    // interesting_lines will contain the lines of interest after the loop.
    $interesting_lines = Array();
    foreach ($lines as $line) {
        // Trim the left side of the line of the * and any whitespace
        $line = substr(ltrim($line), 2);

        // Don't include lines which start with @
        if (substr($line, 0, 1) != "@") {
            // Include this line in the list of interesting lines
            $interesting_lines[] = $line;
        }
    }

    // Rebuild the comment from the lines
    return implode($interesting_lines, "\n");
}

function parse_php_file($source)
{
    $o = array();
    
    // Pass the file to the Zend Engine's tokenizer
    $tokens = token_get_all($source);
    
    foreach ($tokens as $currentToken)
    {
        array_push($o, get_token_info($currentToken));
    }
    
    return $o;
}

function get_token_info($token)
{
    $o = array();
    if (is_string($token))
    {
        $o['type'] = 'string';
        $o['value'] = $token;
    }
    else
    {
        $o['type'] = token_name($token[0]);
        $o['value'] = $token[1];
        $o['line'] = $token[2];
    }
    return $o;
}
?>
