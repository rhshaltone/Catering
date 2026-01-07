<?php
require_once __DIR__ . '/config.php';
// Return CSRF token as JSON for use by static frontend
json_response(['csrf' => csrf_token()]);
