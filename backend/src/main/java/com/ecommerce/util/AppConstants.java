package com.ecommerce.util;

public class AppConstants {

    public static final String[] PUBLIC_URLS = {
            "/api/auth/**",
            "/api-docs/**",
            "/swagger-ui/**",
            "/swagger-ui.html",
            "/v3/api-docs/**"
    };


    public static final String ROLE_CLIENT = "ROLE_CLIENT";
    public static final String ROLE_ADMIN = "ROLE_ADMIN";

    public static final int OTP_LENGTH = 6;
    public static final long OTP_EXPIRATION_MINUTES = 5;

    private AppConstants() {
        // Constructeur privé pour empêcher l'instanciation
    }
}