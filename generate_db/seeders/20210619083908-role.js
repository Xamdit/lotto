'use strict'

module.exports = {
  up: async (queryInterface, Sequelize) => {
    await queryInterface.bulkInsert('tb_role', [
      {
        name_role: 'admin',
        description: 'แอดมิน สามารถเข้าถึงได้ทุกอย่าง',
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        name_role: 'company',
        description: '',
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        name_role: 'master',
        description: '',
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        name_role: 'agent',
        description: '',
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        name_role: 'subagent',
        description: '',
        created_at: new Date(),
        updated_at: new Date()
      }
    ], {})
  },

  down: async (queryInterface, Sequelize) => {
    await queryInterface.bulkDelete('tb_role', null, {})
  }
}
