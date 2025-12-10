package com.ecommerce.service;

import com.ecommerce.dto.request.LoginRequest;
import com.ecommerce.dto.request.OTPRequest;
import com.ecommerce.dto.request.RegisterRequest;
import com.ecommerce.dto.response.AuthResponse;
import com.ecommerce.entity.OTP;
import com.ecommerce.entity.Role;
import com.ecommerce.entity.User;
import com.ecommerce.exception.BadRequestException;
import com.ecommerce.repository.RoleRepository;
import com.ecommerce.repository.UserRepository;
import com.ecommerce.security.JwtTokenProvider;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.authentication.AuthenticationManager;
import org.springframework.security.authentication.UsernamePasswordAuthenticationToken;
import org.springframework.security.core.Authentication;
import org.springframework.security.core.context.SecurityContextHolder;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.util.HashSet;
import java.util.List;
import java.util.Set;
import java.util.stream.Collectors;

@Service
public class AuthService {

    @Autowired
    private UserRepository userRepository;

    @Autowired
    private RoleRepository roleRepository;

    @Autowired
    private PasswordEncoder passwordEncoder;

    @Autowired
    private OTPService otpService;

    @Autowired
    private AuthenticationManager authenticationManager;

    @Autowired
    private JwtTokenProvider tokenProvider;

    // ===================== REGISTER =====================
    @Transactional
    public String register(RegisterRequest request) {

        // Vérifier si l'email existe déjà
        if (userRepository.existsByEmail(request.getEmail())) {
            throw new BadRequestException("Cet email est déjà utilisé");
        }

        // Rôle demandé dans la requête ("ADMIN" ou "CLIENT")
        String roleFromRequest = request.getRole();
        Role.RoleName roleName; // par défaut

        if (roleFromRequest != null && roleFromRequest.equalsIgnoreCase("ADMIN")) {
            roleName = Role.RoleName.ROLE_ADMIN;
        } else {
            roleName = Role.RoleName.ROLE_CLIENT;
        }

        // Créer l'utilisateur
        User user = new User();
        user.setFirstName(request.getFirstName());
        user.setLastName(request.getLastName());
        user.setEmail(request.getEmail());
        user.setPassword(passwordEncoder.encode(request.getPassword()));

        // Si ADMIN -> compte activé directement, sinon il faudra l'OTP
        if (roleName == Role.RoleName.ROLE_ADMIN) {
            user.setEnabled(true);
        } else {
            user.setEnabled(false);
        }

        // Assigner le rôle choisi
        Role role = roleRepository.findByName(roleName)
                .orElseThrow(() -> new RuntimeException("Rôle " + roleName + " non trouvé"));

        Set<Role> roles = new HashSet<>();
        roles.add(role);
        user.setRoles(roles);

        userRepository.save(user);

        // Si CLIENT -> on envoie l'OTP
        if (roleName == Role.RoleName.ROLE_CLIENT) {
            otpService.generateOTP(user.getEmail(), OTP.OTPType.REGISTRATION);
            return "Inscription CLIENT réussie. Un code OTP a été envoyé à votre email.";
        }

        // Si ADMIN -> pas d'OTP, connexion directe possible
        return "Compte ADMIN créé avec succès. Vous pouvez vous connecter immédiatement.";
    }

    // ===================== VERIFY ACCOUNT =====================
    @Transactional
    public String verifyAccount(OTPRequest request) {
        // Vérifier l'OTP
        otpService.verifyOTP(request.getEmail(), request.getCode());

        // Activer le compte
        User user = userRepository.findByEmail(request.getEmail())
                .orElseThrow(() -> new BadRequestException("Utilisateur non trouvé"));

        user.setEnabled(true);
        userRepository.save(user);

        return "Compte activé avec succès";
    }

    // ===================== LOGIN =====================
    public AuthResponse login(LoginRequest request) {
        // Vérifier si le compte existe
        User user = userRepository.findByEmail(request.getEmail())
                .orElseThrow(() -> new BadRequestException("Email ou mot de passe incorrect"));

        // Vérifier si le compte est activé
        if (!user.isEnabled()) {
            throw new BadRequestException("Compte non activé. Veuillez vérifier votre email.");
        }

        // Authentifier l'utilisateur
        Authentication authentication = authenticationManager.authenticate(
                new UsernamePasswordAuthenticationToken(
                        request.getEmail(),
                        request.getPassword()
                )
        );

        SecurityContextHolder.getContext().setAuthentication(authentication);

        // Générer le token JWT
        String token = tokenProvider.generateToken(authentication);

        // Rôles de l'utilisateur
        List<String> roles = user.getRoles().stream()
                .map(role -> role.getName().name())
                .collect(Collectors.toList());

        return new AuthResponse(
                token,
                user.getId(),
                user.getEmail(),
                user.getFirstName(),
                user.getLastName(),
                roles
        );
    }

    // ===================== RESEND OTP =====================
    public String resendOTP(String email) {
        User user = userRepository.findByEmail(email)
                .orElseThrow(() -> new BadRequestException("Utilisateur non trouvé"));

        if (user.isEnabled()) {
            throw new BadRequestException("Ce compte est déjà activé");
        }

        otpService.generateOTP(email, OTP.OTPType.REGISTRATION);
        return "Un nouveau code OTP a été envoyé à votre email";
    }
}
