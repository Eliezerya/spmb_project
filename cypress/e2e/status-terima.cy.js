describe('Admin menerima pendaftaran peserta', () => {
    it('Admin bisa menerima peserta Ilham god', () => {

        // 1. Login sebagai admin
        cy.visit('http://localhost/spmb_project/login.php')

        cy.get('input[name="email"]').type('vayza@mail.com')
        cy.get('input[name="password"]').type('12345678')
        cy.get('button').contains('Login').click()

        // 2. Pastikan masuk admin dashboard
        cy.url().should('include', 'admin_dashboard.php')

        // 3. Cari baris peserta berdasarkan email
        cy.contains('td', 'kayla@mail.com')
            .parents('tr')
            .within(() => {

                // optional: pastikan nama benar
                cy.contains('kayla').should('exist')

                // 4. Klik tombol Terima
                cy.get('button').contains('Terima').click()
            })

        // 5. Konfirmasi alert (confirm dialog)
        cy.on('window:confirm', () => true)

        // 6. Pastikan status berubah jadi Diterima
        cy.contains('td', 'kayla@mail.com')
            .parents('tr')
            .contains('Diterima')
            .should('exist')
    })
})
