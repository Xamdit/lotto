
'use strict'

module.exports = {
  up: async (queryInterface, Sequelize) => {
    /**
     * Add altering commands here.
     *
     * Example:
     * await queryInterface.createTable('users', { id: Sequelize.INTEGER });
     */
    queryInterface.createTable('tb_users_level',
      {
        id: {
          type: Sequelize.DataTypes.INTEGER,
          primaryKey: true,
          autoIncrement: true
        },
        user_id: {
          type: Sequelize.DataTypes.INTEGER,
          references: {
            model: {
              tableName: 'tb_users',
              key: 'id'
            }
          },
          allowNull: true
        },
        user_id_parent: {
          type: Sequelize.DataTypes.INTEGER,
          references: {
            model: {
              tableName: 'tb_users',
              key: 'id'
            }
          },
          allowNull: true
        },
        user_id_company: {
          type: Sequelize.DataTypes.INTEGER,
          references: {
            model: {
              tableName: 'tb_users',
              key: 'id'
            }
          },
          allowNull: true
        },
        user_id_master: {
          type: Sequelize.DataTypes.INTEGER,
          references: {
            model: {
              tableName: 'tb_users',
              key: 'id'
            }
          },
          allowNull: true
        },
        user_id_agent: {
          type: Sequelize.DataTypes.INTEGER,
          references: {
            model: {
              tableName: 'tb_users',
              key: 'id'
            }
          },
          allowNull: true
        },
        user_id_subagent: {
          type: Sequelize.DataTypes.INTEGER,
          references: {
            model: {
              tableName: 'tb_users',
              key: 'id'
            }
          },
          allowNull: true
        },
        created_by: {
          type: Sequelize.DataTypes.INTEGER(2),
          allowNull: true,
        },
        updated_by: {
          type: Sequelize.DataTypes.INTEGER(2),
          allowNull: true,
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
    await queryInterface.dropTable('tb_users_level')
  }
}
