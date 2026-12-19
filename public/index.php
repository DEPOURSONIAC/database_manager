<?php

/*
    Main entry point of the web application.
    Initializes the environment and lets the router handle the request.
*/

// ---------------
// CONFIGURATION
// ---------------

require_once __DIR__ . '/../config/config.php';


// ---------------
// DEPENDENCIES
// ---------------

require_once ROOT . '/config/database.php';
require_once ROOT . '/core/helpers.php';
require_once ROOT . '/core/bootstrap.php';
require_once ROOT . '/core/router.php';


// ---------------
// ROUTING
// ---------------


// Get the requested route.
$route = getRoute();

// Check whether the user is allowed to access this route.
$route = protectRoute($route);

// Get the arguments required by the route handler.
$args = getRouteArguments($route);

// Execute the function associated with the route.
executeRoute($route, $args);