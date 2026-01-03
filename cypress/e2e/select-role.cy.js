describe('Superadmin mengubah role user menjadi admin', () => {
    it('Superadmin bisa mengubah role user', () => {

        // 1. Login sebagai superadmin
        cy.visit('http://localhost/spmb_project/login.php')

        cy.get('input[name="email"]').type('eliezer@asd')
        cy.get('input[name="password"]').type('123')
        cy.get('button').contains('Login').click()

        // 2. Pastikan masuk halaman superadmin
        cy.url().should('include', 'superadmin_users.php')

        // 3. Cari baris user berdasarkan email
        cy.contains('td', 'user_1767084542928@test.com')
            .parents('tr')
            .within(() => {

                // 4. Ubah role jadi admin
                cy.get('select[name="role"]').select('admin')

                // 5. Simpan perubahan
                cy.get('button').contains('Simpan').click()
            })

        // 6. Pastikan ada feedback sukses (kalau ada flash message)
        cy.contains('Role diubah').should('exist')
    })
})
