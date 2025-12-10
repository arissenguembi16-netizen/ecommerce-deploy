package com.ecommerce.repository;

import com.ecommerce.entity.OTP;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;

import java.util.Optional;

@Repository
public interface OTPRepository extends JpaRepository<OTP, Long> {

    void deleteByEmail(String email);

    Optional<OTP> findByEmailAndCodeAndUsedFalse(String email, String code);
}
