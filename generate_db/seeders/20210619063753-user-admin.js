
module.exports = {
  up: async (queryInterface, Sequelize) => {
    await queryInterface.bulkInsert('tb_users', [{
      ref_id: 'AG_00001',
      username: 'admin',
      firstname: 'admin',
      lastname: 'uncle',
      email: 'example@mail.com',
      tel: '',
      password_digest: 'deadec414f25e08d7266b84b300b78d1e95c377de77dfb105fcc20fee22ac646df94879c41431dea9932f133f5b2312b2c20eba71a84e6d37a048377e0e3069amyJ91jtspgA7h893twW4o9nbSP7V33c5u4RXtJixWRw=',
      salt: '',
      names: 'admin',
      type_user: 1,
      credit: 100000.00,
      credit_balance: 100000.00,
      sts: 1,
      created_by: null,
      updated_by: null,
      created_at: new Date(),
      updated_at: new Date()
    }
    ], {})
  },
  down: async (queryInterface, Sequelize) => {
    await queryInterface.bulkDelete('tb_users', null, {})
  }
}
