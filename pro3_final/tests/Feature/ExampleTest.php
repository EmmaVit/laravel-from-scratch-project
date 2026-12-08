<?php

test('the root url redirects to the ideas page', function () {
    $this->get('/')->assertRedirect('/ideas');
});
