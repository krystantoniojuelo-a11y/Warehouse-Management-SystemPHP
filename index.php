<?php
// index.php
session_start();

/**
 * Gatekeeper Routing Matrix
 * If an authenticated user token is already stored in the active cookie session,
 * bypass the entrance and route them straight into the live Product Store.
 * Otherwise, force-redirect them to the Manager Login page.
 */
if (isset($_SESSION['wms_user'])) {
    header("Location: ProductStore.php");
    exit();
} else {
    header("Location: ManagerLogin.php");
    exit();
}
?>