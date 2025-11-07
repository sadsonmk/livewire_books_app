<?php

test('the application returns a successful response', function () {
    $response = $this->get('/create');

    $response->assertStatus(200);
});
