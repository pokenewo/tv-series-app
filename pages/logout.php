<?php

session_start();

session_destroy();

header("Location: ".$GLOBALS['DOCUMENT_DIR']."home.php") ;