describe('User login dan akses apply page', () => {
    it('User bisa login dan membuka form pendaftaran', () => {

        cy.visit('http://localhost/spmb_project/login.php')

        // login sebagai USER
        cy.get('input[name="email"]').type('user_1767084350622@test.com')
        cy.get('input[name="password"]').type('password123')
        cy.get('button').contains('Login').click()

        // pastikan masuk ke dashboard user
        cy.url().should('include', 'user_dashboard.php')

        // buka halaman apply
        cy.visit('http://localhost/spmb_project/apply.php')

        // pastikan form pendaftaran muncul
        cy.contains('Formulir Pendaftaran').should('exist')
        cy.get('input[name="full_name"]').should('exist')
        cy.get('input[type="file"]').should('exist')
    })
})
