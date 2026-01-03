describe('Login', () => {
    it('Admin bisa login dan masuk dashboard', () => {
        cy.visit('http://localhost/spmb_project/login.php')

        cy.get('input[name="email"]').type('eliezer@asd')
        cy.get('input[name="password"]').type('123')

        cy.get('button').contains('Login').click()

        cy.url().should('include', 'superadmin_users.php')
    })
})
