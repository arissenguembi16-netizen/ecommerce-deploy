package com.ecommerce.config;

import com.ecommerce.entity.Role;
import com.ecommerce.repository.RoleRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.CommandLineRunner;
import org.springframework.stereotype.Component;

@Component
public class DataInitializer implements CommandLineRunner {

    @Autowired
    private RoleRepository roleRepository;

    @Override
    public void run(String... args) throws Exception {
        // Créer les rôles s'ils n'existent pas
        if (roleRepository.findByName(Role.RoleName.ROLE_CLIENT).isEmpty()) {
            Role clientRole = new Role();
            clientRole.setName(Role.RoleName.ROLE_CLIENT);
            roleRepository.save(clientRole);
            System.out.println("Rôle CLIENT créé");
        }

        if (roleRepository.findByName(Role.RoleName.ROLE_ADMIN).isEmpty()) {
            Role adminRole = new Role();
            adminRole.setName(Role.RoleName.ROLE_ADMIN);
            roleRepository.save(adminRole);
            System.out.println("Rôle ADMIN créé");
        }
    }
}