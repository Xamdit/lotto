'use strict';

module.exports = {
  up: async (queryInterface, Sequelize) => {

    await queryInterface.bulkInsert('tb_users_type', [
      {
        type_name: 'Company',
        level_priority: 5,
        sts: 1,
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        type_name: 'Senior',
        level_priority: 4,
        sts: 1,
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        type_name: 'Master',
        level_priority: 3,
        sts: 1,
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        type_name: 'Agent',
        level_priority: 2,
        sts: 1,
        created_at: new Date(),
        updated_at: new Date()
      },
      {
        type_name: 'User',
        level_priority: 1,
        sts: 1,
        created_at: new Date(),
        updated_at: new Date()
      }
    ], {});

  },

  down: async (queryInterface, Sequelize) => {

    await queryInterface.bulkDelete('tb_users_type', null, {});

  }
};
