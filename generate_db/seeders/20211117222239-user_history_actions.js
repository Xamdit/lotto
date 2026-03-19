'use strict';

module.exports = {
  up: async (queryInterface, Sequelize) => {

    await queryInterface.bulkInsert('tb_users_history_actions', [
      {
        action_name: 'Login',
        created_at: new Date(),
        updated_at: new Date(),
        sts: 1
      },
      {
        action_name: 'Logout',
        created_at: new Date(),
        updated_at: new Date(),
        sts: 1
      },
      {
        action_name: 'ข้อมูลสมาชิก',
        created_at: new Date(),
        updated_at: new Date(),
        sts: 1
      },
      {
        action_name: 'ข้อมูลผู้ใช้ระบบ',
        created_at: new Date(),
        updated_at: new Date(),
        sts: 1
      },
      {
        action_name: 'ข้อมูลสิทธิ์การใช้งาน',
        created_at: new Date(),
        updated_at: new Date(),
        sts: 1
      }
    ], {});
  },

  down: async (queryInterface, Sequelize) => {

    await queryInterface.bulkDelete('tb_users_history_actions', null, {});
  }
};
