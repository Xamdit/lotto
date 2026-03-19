
'use strict'

module.exports = {
  up: async (queryInterface, Sequelize) => {
    /**
     * Add altering commands here.
     *
     * Example:
     * await queryInterface.createTable('users', { id: Sequelize.INTEGER });
     */
    queryInterface.createTable('tb_users',
      {
        id: {
          type: Sequelize.DataTypes.INTEGER,
          primaryKey: true,
          autoIncrement: true
        },
        ref_id: {
          type: Sequelize.DataTypes.STRING(50),
          allowNull: true
        },
        mapping_user_id: {
          type: Sequelize.DataTypes.INTEGER,
          allowNull: true
        },
        username: {
          type: Sequelize.DataTypes.STRING(50),
          allowNull: true
        },
        firstname: {
          type: Sequelize.DataTypes.STRING(50),
          allowNull: true
        },
        lastname: {
          type: Sequelize.DataTypes.STRING(50),
          allowNull: true
        },
        email: {
          type: Sequelize.DataTypes.STRING(100),
          allowNull: true
        },
        tel: {
          type: Sequelize.DataTypes.STRING(50),
          allowNull: true
        },
        password_digest: {
          type: Sequelize.DataTypes.STRING(255),
          allowNull: true
        },
        salt: {
          type: Sequelize.DataTypes.STRING(100),
          allowNull: true
        },
        names: {
          type: Sequelize.DataTypes.STRING(50),
          allowNull: true
        },
        type_user: {
          type: Sequelize.DataTypes.INTEGER,
          references: {
            model: {
              tableName: 'tb_users_type',
              key: 'id'
            }
          },
          allowNull: false,
          comment: 'ref tb_user_type',
          defaultValue: 1
        },
        credit: {
          type: Sequelize.DataTypes.DECIMAL(15, 2),
          allowNull: true
        },
        credit_balance: {
          type: Sequelize.DataTypes.DECIMAL(15, 2),
          allowNull: true
        },
        salt: {
          type: Sequelize.DataTypes.STRING(100),
          allowNull: true
        },
        sts: {
          type: Sequelize.DataTypes.INTEGER(2),
          allowNull: false,
          defaultValue: 1,
          comment: '1:ปกติ(ใช้งาน),2:ระงับ (แสดงข้อมูล แต่ไม่ใช้งาน),0:ลบ (ไม่แสดงข้อมูล)'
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
    await queryInterface.dropTable('tb_users')
  }
}
