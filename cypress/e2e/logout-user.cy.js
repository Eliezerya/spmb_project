describe('User logout', () => {
    it('User bisa logout dari dashboard', () => {

        // 1. Login sebagai user
        cy.visit('http://localhost/spmb_project/login.php')

        cy.get('input[name="email"]').type('siswa2@mail.com')
        cy.get('input[name="password"]').type('12345678')
        cy.get('button').contains('Login').click()

        // 2. Pastikan masuk user dashboard
        cy.url().should('include', 'user_dashboard.php')

        // 3. Klik tombol Logout
        cy.get('a').contains('Logout').click()

        // 4. Pastikan kembali ke halaman login
        cy.url().should('include', 'index.php')

        // 5. Pastikan session benar-benar hilang
        cy.visit('http://localhost/spmb_project/user_dashboard.php')
        cy.url().should('include', 'login.php')
    })
})
