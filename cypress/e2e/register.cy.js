describe('Register', () => {
    it('User bisa registrasi dengan data valid', () => {

        const randomEmail = `user_${Date.now()}@test.com`

        cy.visit('http://localhost/spmb_project/register.php')

        cy.get('input[name="name"]').type('User Cypress')
        cy.get('input[name="email"]').type(randomEmail)
        cy.get('input[name="password"]').type('password123')
        cy.get('input[name="confirm_password"]').type('password123')

        cy.get('button').contains('Daftar').click()

        // setelah register sukses, redirect ke login
        cy.url().should('include', 'login.php')

        // flash message muncul
        cy.contains('Registrasi berhasil').should('exist')
    })
})
