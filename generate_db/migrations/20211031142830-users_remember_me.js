'use strict';

module.exports = {
  up: async (queryInterface, Sequelize) => {

    await queryInterface.createTable('tb_users_remember_me', {
      id: {
        type: Sequelize.INTEGER,
        allowNull: false,
        autoIncrement: true,
        primaryKey: true
      },
      user_id: {
        type: Sequelize.INTEGER,
        allowNull: false,
        references: {
          model: {
            tableName: 'tb_users',
            key: 'id'
          }
        },
        defaultValue: 0
      },
      token: {
        type: Sequelize.STRING(255),
        allowNull: false,
        defaultValue: 0
      },
      token_is_expriy: {
        type: Sequelize.BOOLEAN,
        allowNull: false,
        defaultValue: false
      },
      ip_client: {
        type: Sequelize.STRING(255),
        allowNull: false,
        defaultValue: false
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

    await queryInterface.dropTable('tb_users_remember_me');

  }
};
