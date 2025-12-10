package com.ecommerce.service;

import com.ecommerce.entity.OTP;
import com.ecommerce.exception.BadRequestException;
import com.ecommerce.repository.OTPRepository;
import com.ecommerce.util.AppConstants;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDateTime;
import java.util.Random;

@Service
public class OTPService {

    @Autowired
    private OTPRepository otpRepository;

    @Autowired
    private EmailService emailService;

    @Value("${app.otp.expiration}")
    private long otpExpiration;

    @Transactional
    public String generateOTP(String email, OTP.OTPType type) {
        // Supprimer les anciens OTP pour cet email
        otpRepository.deleteByEmail(email);

        // Générer un nouveau code OTP
        String code = generateRandomCode();

        // Créer l'entité OTP
        OTP otp = new OTP();
        otp.setCode(code);
        otp.setEmail(email);
        otp.setType(type);
        otp.setExpiryDate(LocalDateTime.now().plusSeconds(otpExpiration / 1000));
        otp.setUsed(false);

        otpRepository.save(otp);

        // Envoyer l'email
        String subject = type == OTP.OTPType.REGISTRATION ?
                "Code d'activation de compte" : "Code de réinitialisation de mot de passe";
        String message = String.format(
                "Votre code OTP est: %s\n\nCe code expire dans %d minutes.",
                code, AppConstants.OTP_EXPIRATION_MINUTES
        );
        emailService.sendEmail(email, subject, message);

        return code;
    }

    @Transactional
    public boolean verifyOTP(String email, String code) {
        OTP otp = otpRepository.findByEmailAndCodeAndUsedFalse(email, code)
                .orElseThrow(() -> new BadRequestException("Code OTP invalide"));

        if (otp.isExpired()) {
            throw new BadRequestException("Le code OTP a expiré");
        }

        if (otp.isUsed()) {
            throw new BadRequestException("Le code OTP a déjà été utilisé");
        }

        otp.setUsed(true);
        otpRepository.save(otp);

        return true;
    }

    private String generateRandomCode() {
        Random random = new Random();
        StringBuilder code = new StringBuilder();
        for (int i = 0; i < AppConstants.OTP_LENGTH; i++) {
            code.append(random.nextInt(10));
        }
        return code.toString();
    }
}