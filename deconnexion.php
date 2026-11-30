<?php
require __DIR__ . '/includes/functions.php';
unset($_SESSION['user']);
session_regenerate_id(true);
flash('Vous êtes déconnecté.');
redirect('index.php');
