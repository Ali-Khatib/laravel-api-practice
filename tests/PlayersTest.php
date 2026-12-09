<?php

use App\Players;

test('it parses one player correctly', function () {
    $csv = "name,email,score\nLeBron James,lebron@lakers.com,25";

    $parser = new Players;
    $result = $parser->parse($csv);

    expect($result)->toHaveCount(1);
    expect($result[0]['name'])->toBe('LeBron James');
    expect($result[0]['score'])->toBe(25);
});

test('it parses multiple players correctly', function () {
    $csv = "name,email,score\nLeBron James,lebron@lakers.com,25\nJalen Brunson,jalen.brunson@knicks.com,11";

    $parser = new Players;
    $result = $parser->parse($csv);

    expect($result)->toHaveCount(2);
    expect($result[0]['name'])->toBe('LeBron James');
    expect($result[1]['name'])->toBe('Jalen Brunson');
    expect($result[1]['score'])->toBe(11);
    expect($result[0]['score'])->toBe(25);
});

test('it handles different column orders correctly', function () {

    $csv = "score,name,email\n25,LeBron James,lebron@lakers.com";

    $parser = new Players;
    $result = $parser->parse($csv);

    expect($result[0]['name'])->toBe('LeBron James');
    expect($result[0]['email'])->toBe('lebron@lakers.com');
    expect($result[0]['score'])->toBe(25);

});

test('it handles an empty CSV', function () {
    $csv = '';

    $parser = new Players;
    $result = $parser->parse($csv);

    expect($result)->toBe([]);
});

test('it rejects invalid input', function () {
    $csv = "name,email,score\nJalen Brunson,,11";

    $parser = new Players;

    expect(fn () => $parser->parse($csv))
        ->toThrow(InvalidArgumentException::class);
});

test('it rejects rows with missing columns', function () {
    $csv = "name,email,score\nLeBron James,lebron@lakers.com";

    $parser = new Players;

    expect(fn () => $parser->parse($csv))
        ->toThrow(InvalidArgumentException::class);
});
