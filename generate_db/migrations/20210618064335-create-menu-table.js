'use strict'

module.exports = {
  up: async (queryInterface, Sequelize) => {
    await queryInterface.createTable('tb_menu', {
      id: {
        type: Sequelize.INTEGER,
        allowNull: false,
        autoIncrement: true,
        primaryKey: true
      },
      name_menu: {
        type: Sequelize.STRING(100),
        allowNull: true
      },
      menu_icon: {
        type: Sequelize.STRING(100),
        allowNull: true
      },
      lv_menu: {
        type: Sequelize.STRING(10),
        allowNull: true
      },
      parent_lv1: {
        type: Sequelize.INTEGER,
        allowNull: true
      },
      parent_lv2: {
        type: Sequelize.INTEGER,
        allowNull: true
      },
      parent_lv3: {
        type: Sequelize.INTEGER,
        allowNull: true
      },
      order: {
        type: Sequelize.INTEGER,
        allowNull: true
      },
      path_menu: {
        type: Sequelize.STRING(100),
        allowNull: true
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
    await queryInterface.dropTable('tb_menu')
  }
}
