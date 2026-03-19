
'use strict'

module.exports = {
  up: async (queryInterface, Sequelize) => {
    /**
     * Add altering commands here.
     *
     * Example:
     * await queryInterface.createTable('users', { id: Sequelize.INTEGER });
     */
    queryInterface.createTable('tb_users_type',
      {
        id: {
          type: Sequelize.DataTypes.INTEGER,
          primaryKey: true,
          autoIncrement: true
        },
        type_name: {
          type: Sequelize.DataTypes.STRING(100),
          allowNull: false
        },
        level_priority: {
          type: Sequelize.DataTypes.INTEGER(2),
          allowNull: false
        },
        sts: {
          type: Sequelize.DataTypes.INTEGER(2),
          allowNull: false,
          defaultValue: 1,
          comment: '1:active,2:inactive'
        },
        created_at: {
          type: Sequelize.DataTypes.DATE,
          allowNull: false,
          defaultValue: Sequelize.DataTypes.NOW
        },
        updated_at: {
          type: Sequelize.DataTypes.DATE,
          allowNull: false,
          defaultValue: Sequelize.DataTypes.NOW
        }
      }
    )
  },

  down: async (queryInterface, Sequelize) => {
    await queryInterface.dropTable('tb_users_type')
  }
}
