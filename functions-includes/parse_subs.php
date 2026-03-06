<?php



function subs_to_json($subsString, $format = 'auto') {
    // Auto-detectar formato si no se especifica
    if ($format === 'auto') {
        // SBV usa formato de tiempo con puntos: 0:00:01.400,0:00:04.360
        // SRT usa comas: 00:00:01,400 --> 00:00:04,360
        if (preg_match('/\d+:\d{2}:\d{2}\.\d{3},\d+:\d{2}:\d{2}\.\d{3}/', $subsString)) {
            $format = 'sbv';
        } else {
            $format = 'srt';
        }
    }
    
    $subtitles = [];
    
    if ($format === 'sbv') {
        $subtitles = parse_sbv($subsString);
    } else {
        $subtitles = parse_srt($subsString);
    }
    
    return json_encode($subtitles, JSON_UNESCAPED_UNICODE);
}

function parse_srt($srtString) {
    $blocks = preg_split('/\n\s*\n/', trim($srtString));
    $subtitles = [];
    
    foreach ($blocks as $block) {
        $lines = explode("\n", trim($block));
        
        if (count($lines) < 3) continue;
        
        // Línea 2: timestamps formato SRT (00:00:01,400 --> 00:00:04,360)
        if (preg_match('/(\d{2}):(\d{2}):(\d{2}),(\d{3})\s*-->\s*(\d{2}):(\d{2}):(\d{2}),(\d{3})/', $lines[1], $matches)) {
            $start = (
                intval($matches[1]) * 3600000 +
                intval($matches[2]) * 60000 +
                intval($matches[3]) * 1000 +
                intval($matches[4])
            );
            
            $end = (
                intval($matches[5]) * 3600000 +
                intval($matches[6]) * 60000 +
                intval($matches[7]) * 1000 +
                intval($matches[8])
            );
            
            $text = implode(' ', array_slice($lines, 2));
            
            $subtitles[] = [
                'start' => $start,
                'end' => $end,
                'text' => $text
            ];
        }
    }
    
    return $subtitles;
}

function parse_sbv($sbvString) {
    $blocks = preg_split('/\n\s*\n/', trim($sbvString));
    $subtitles = [];
    
    foreach ($blocks as $block) {
        $lines = explode("\n", trim($block));
        
        if (count($lines) < 2) continue;
        
        // Línea 1: timestamps formato SBV (0:00:01.400,0:00:04.360)
        // Puede tener horas opcionales
        if (preg_match('/(\d+):(\d{2}):(\d{2})\.(\d{3}),(\d+):(\d{2}):(\d{2})\.(\d{3})/', $lines[0], $matches)) {
            $start = (
                intval($matches[1]) * 3600000 +
                intval($matches[2]) * 60000 +
                intval($matches[3]) * 1000 +
                intval($matches[4])
            );
            
            $end = (
                intval($matches[5]) * 3600000 +
                intval($matches[6]) * 60000 +
                intval($matches[7]) * 1000 +
                intval($matches[8])
            );
            
            $text = implode(' ', array_slice($lines, 1));
            
            $subtitles[] = [
                'start' => $start,
                'end' => $end,
                'text' => $text
            ];
        }
    }
    
    return $subtitles;
}
