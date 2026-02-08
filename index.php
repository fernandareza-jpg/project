<?php
session_start();
include "./config/koneksi.php";

header("Location: ./auth/form_login.php");
