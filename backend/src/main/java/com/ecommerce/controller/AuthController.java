package com.ecommerce.controller;

import com.ecommerce.dto.request.LoginRequest;
import com.ecommerce.dto.request.OTPRequest;
import com.ecommerce.dto.request.RegisterRequest;
import com.ecommerce.dto.response.AuthResponse;
import com.ecommerce.service.AuthService;
import io.swagger.v3.oas.annotations.Operation;
import io.swagger.v3.oas.annotations.tags.Tag;
import jakarta.validation.Valid;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/auth")
@Tag(name = "Authentification", description = "Endpoints pour l'inscription, la connexion et l'activation de compte via OTP")
public class AuthController {

    @Autowired
    private AuthService authService;

    @PostMapping("/register")
    @Operation(summary = "Inscription d'un nouvel utilisateur")
    public ResponseEntity<String> register(@Valid @RequestBody RegisterRequest request) {
        String message = authService.register(request);
        return new ResponseEntity<>(message, HttpStatus.CREATED);
    }

    @PostMapping("/verify-otp")
    @Operation(summary = "Vérifier le code OTP et activer le compte")
    public ResponseEntity<String> verifyAccount(@Valid @RequestBody OTPRequest request) {
        String message = authService.verifyAccount(request);
        return ResponseEntity.ok(message);
    }

    @PostMapping("/login")
    @Operation(summary = "Connexion et génération du token JWT")
    public ResponseEntity<AuthResponse> login(@Valid @RequestBody LoginRequest request) {
        AuthResponse response = authService.login(request);
        return ResponseEntity.ok(response);
    }

    @PostMapping("/resend-otp")
    @Operation(summary = "Renvoyer un code OTP pour activer le compte")
    public ResponseEntity<String> resendOTP(@RequestParam String email) {
        String message = authService.resendOTP(email);
        return ResponseEntity.ok(message);
    }
}
