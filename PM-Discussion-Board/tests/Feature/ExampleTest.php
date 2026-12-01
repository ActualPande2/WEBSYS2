<?php

test('the root route redirects to the discussion feed', function () {
    $this->get('/')->assertRedirect(route('threads.index'));
});
