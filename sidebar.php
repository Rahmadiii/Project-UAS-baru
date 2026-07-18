<?php
/*
|--------------------------------------------------------------------------
| Smart Event Campus v2.0
| File : includes/sidebar.php
|--------------------------------------------------------------------------
*/

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

    <div class="logo">
        <i class="bi bi-calendar-event-fill"></i><br>
        Smart Event
    </div>

    <ul>

        <li>

            <a href="<?= BASE_URL ?>dashboard/index.php"
                class="<?= ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : '' ?>">

                <i class="bi bi-speedometer2"></i>

                Dashboard

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>event/index.php"
                class="<?= (strpos($_SERVER['REQUEST_URI'], 'event/index.php') !== false) ? 'active' : '' ?>">

                <i class="bi bi-calendar-week"></i>

                Data Event

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>event/tambah.php"
                class="<?= (strpos($_SERVER['REQUEST_URI'], 'tambah.php') !== false) ? 'active' : '' ?>">

                <i class="bi bi-plus-circle"></i>

                Tambah Event

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>auth/logout.php">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </a>

        </li>

    </ul>

</div>