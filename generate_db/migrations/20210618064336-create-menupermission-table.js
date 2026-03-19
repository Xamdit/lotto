'use strict'

module.exports = {
  up: async (queryInterface, Sequelize) => {
    await queryInterface.createTable('tb_menu_permission', {
      role_id: {
        type: Sequelize.INTEGER,
        allowNull: false,
        references: {
          model: {
            tableName: 'tb_role',
            key: 'id'
          }
        },
        defaultValue: 0
      },
      menu_id: {
        type: Sequelize.INTEGER,
        references: {
          model: {
            tableName: 'tb_menu',
            key: 'id'
          }
        },
        allowNull: false,
        defaultValue: 0
      },
      all_permission: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 0
      },
      create_permission: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 0
      },
      delete_permission: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 0
      },
      edit_permission: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 0
      },
      print_permission: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 0
      },
      export_permission: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 0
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
      },
      sts: {
        type: Sequelize.INTEGER(2),
        allowNull: false,
        defaultValue: 1,
        comment: '1:Active,0:InActive'
      }
    })
  },

  down: async (queryInterface, Sequelize) => {
    await queryInterface.dropTable('tb_menu_permission')
  }
}
