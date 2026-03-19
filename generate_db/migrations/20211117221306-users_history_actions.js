'use strict';

module.exports = {
  up: async (queryInterface, Sequelize) => {

    await queryInterface.createTable('tb_users_history_actions', {
      id: {
        type: Sequelize.INTEGER,
        allowNull: false,
        autoIncrement: true,
        primaryKey: true
      },
      action_name: {
        type: Sequelize.STRING(255),
        allowNull: false
      },
      sts: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 1,
        comment: '1:Active,0:InActive'
      },
      created_by: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0
      },
      updated_by: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0
      },
      created_at: {
        allowNull: false,
        type: Sequelize.DATE,
        defaultValue: Sequelize.DataTypes.NOW
      },
      updated_at: {
        allowNull: false,
        type: Sequelize.DATE,
        defaultValue: Sequelize.DataTypes.NOW
      }
    });

  },

  down: async (queryInterface, Sequelize) => {

    await queryInterface.dropTable('tb_users_history_actions');

  }
};
