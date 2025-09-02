<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * CSRF Protection Method
     * --------------------------------------------------------------------------
     *
     * Protection Method for Cross Site Request Forgery protection.
     *
     * @var string 'cookie' or 'session'
     */
    public string $csrfProtection = 'cookie';

    /**
     * --------------------------------------------------------------------------
     * CSRF Token Randomization
     * --------------------------------------------------------------------------
     *
     * Randomize the CSRF Token for added security.
     */
    public bool $tokenRandomize = false;

    /**
     * --------------------------------------------------------------------------
     * CSRF Token Name
     * --------------------------------------------------------------------------
     *
     * Token name for Cross Site Request Forgery protection.
     */
    public string $tokenName = 'csrf_token';

    /**
     * --------------------------------------------------------------------------
     * CSRF Header Name
     * --------------------------------------------------------------------------
     *
     * Header name for Cross Site Request Forgery protection.
     */
    public string $headerName = 'X-CSRF-TOKEN';

    /**
     * --------------------------------------------------------------------------
     * CSRF Cookie Name
     * --------------------------------------------------------------------------
     *
     * Cookie name for Cross Site Request Forgery protection.
     */
    public string $cookieName = 'csrf_cookie_name';

    /**
     * --------------------------------------------------------------------------
     * CSRF Expires
     * --------------------------------------------------------------------------
     *
     * Expiration time for Cross Site Request Forgery protection cookie.
     *
     * Defaults to two hours (in seconds).
     */
    public int $expires = 7200;

    /**
     * --------------------------------------------------------------------------
     * CSRF Regenerate
     * --------------------------------------------------------------------------
     *
     * Regenerate CSRF Token on every submission.
     */
    public bool $regenerate = true;

    /**
     * --------------------------------------------------------------------------
     * CSRF Redirect
     * --------------------------------------------------------------------------
     *
     * Redirect to previous page with error on failure.
     *
     * @see https://codeigniter4.github.io/userguide/libraries/security.html#redirection-on-failure
     */
    public bool $redirect = true;

    /**
     * --------------------------------------------------------------------------
     * SameSite Attribute
     * --------------------------------------------------------------------------
     *
     * SameSite attribute for CSRF cookie.
     * This can be set to 'Lax', 'Strict', or 'None'.
     * 'None' requires the Secure attribute to be set.
     */
    public string $samesite = 'Lax'; // 'Lax', 'Strict', 'None'

    // XSS Filtering
    /**
     * --------------------------------------------------------------------------
     * XSS Filtering
     * --------------------------------------------------------------------------
     *
     * Enable or disable XSS filtering.
     */
    public bool $enableXSS = true;

    // Honeypot (anti-spam)
    /**
     * --------------------------------------------------------------------------
     * Honeypot Protection
     * --------------------------------------------------------------------------
     *
     * Enable or disable Honeypot protection.
     * This is a simple anti-spam measure that adds a hidden field to forms.
     */
    public bool $enableHoneypot = false;

    // CSP (Content Security Policy)
    /**
     * --------------------------------------------------------------------------
     * Content Security Policy
     * --------------------------------------------------------------------------
     *
     * Enable or disable Content Security Policy.
     * This helps prevent XSS attacks by controlling resources the user agent is allowed to load.
     */
    public bool $CSPEnabled = false;
}
