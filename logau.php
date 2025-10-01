<?php
    session_star();
    session_destroy();
    header("Location: index.php");
    