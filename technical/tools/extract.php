<?php
/** Read-only CLI token inventory. Input: JSON source paths. Never includes application files. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$paths = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
$result = [];
foreach ($paths as $path) {
    $source = file_get_contents($path);
    if ($source === false) { throw new RuntimeException('Cannot read source'); }
    $flat = [];
    $offset = 0;
    $line = 1;
    foreach (token_get_all($source) as $token) {
        $text = is_array($token) ? $token[1] : $token;
        $flat[] = ['id' => is_array($token) ? $token[0] : null, 'text' => $text, 'offset' => $offset, 'line' => $line];
        $offset += strlen($text);
        $line += substr_count($text, "\n");
    }
    $classes = [];
    $functions = [];
    $count = count($flat);
    for ($i = 0; $i < $count; $i++) {
        $token = $flat[$i];
        if (in_array($token['id'], [T_CLASS, T_INTERFACE, T_TRAIT], true)) {
            $j = $i + 1;
            while ($j < $count && in_array($flat[$j]['id'], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) { $j++; }
            if ($j < $count && $flat[$j]['id'] === T_STRING) { $classes[] = ['name' => $flat[$j]['text'], 'line' => $token['line']]; }
        }
        if ($token['id'] !== T_FUNCTION) { continue; }
        $j = $i + 1;
        while ($j < $count && ($flat[$j]['id'] === T_WHITESPACE || $flat[$j]['text'] === '&' || in_array($flat[$j]['id'], [T_AMPERSAND_FOLLOWED_BY_VAR_OR_VARARG, T_AMPERSAND_NOT_FOLLOWED_BY_VAR_OR_VARARG], true))) { $j++; }
        if ($j >= $count || $flat[$j]['id'] !== T_STRING) { continue; }
        $name = $flat[$j]['text'];
        $paren = 0;
        for ($end = $j; $end < $count; $end++) {
            $text = $flat[$end]['text'];
            if ($text === '(') { $paren++; }
            if ($text === ')') { $paren--; }
            if ($paren === 0 && ($text === '{' || $text === ';')) { break; }
        }
        if ($end >= $count) { continue; }
        $signature = trim(substr($source, $token['offset'], $flat[$end]['offset'] - $token['offset']));
        $start = $flat[$end]['offset'];
        $finish = $start;
        if ($flat[$end]['text'] === '{') {
            $depth = 1;
            for ($k = $end + 1; $k < $count; $k++) {
                if ($flat[$k]['text'] === '{' || in_array($flat[$k]['id'], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true)) { $depth++; }
                if ($flat[$k]['text'] === '}') { $depth--; }
                if ($depth === 0) { $finish = $flat[$k]['offset'] + 1; break; }
            }
        }
        $functions[] = ['name' => $name, 'line' => $token['line'], 'body_line' => $flat[$end]['line'], 'signature' => preg_replace('/\s+/', ' ', $signature), 'body' => substr($source, $start, $finish - $start)];
    }
    $result[$path] = ['classes' => $classes, 'functions' => $functions, 'lines' => $line, 'sha256' => hash('sha256', $source)];
}
echo json_encode($result, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
