describe('SPMB Smoke Test', () => {
    it('Halaman utama bisa dibuka', () => {
        cy.visit('http://localhost/spmb_project')
        cy.contains('SPMB')
    })
})
