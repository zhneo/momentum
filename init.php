<?php
session_start();

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function current_user_name(): ?string {
    return $_SESSION['username'] ?? null;
}
