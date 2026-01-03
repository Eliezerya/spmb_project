describe('Login', () => {
    it('Admin bisa login dan masuk dashboard', () => {
        cy.visit('http://localhost/spmb_project/login.php')

        cy.get('input[name="email"]').type('siswa2@mail.com')
        cy.get('input[name="password"]').type('12345678')

        cy.get('button').contains('Login').click()

        cy.url().should('include', 'user_dashboard.php')
    })
})
