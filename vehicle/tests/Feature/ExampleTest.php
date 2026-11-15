<?php

test('redirects the root page to the dashboard', function () {
    $this->get('/')->assertRedirect(route('dashboard'));
});
