"use strict";

module.exports = {
  up: async (queryInterface, Sequelize) => {
    await queryInterface.createTable("tb_lotto_gain_lose_temp", {
      id: {
        type: Sequelize.INTEGER,
        allowNull: false,
        autoIncrement: true,
        primaryKey: true,
      },
      user_id: {
        type: Sequelize.INTEGER,
        allowNull: false,
        references: {
          model: {
            tableName: "tb_users",
            key: "id",
          },
        },
        defaultValue: 0,
      },
      lotto_type: {
        type: Sequelize.INTEGER,
        allowNull: false,
        defaultValue: 0,
      },
      lotto_date: {
        allowNull: false,
        type: Sequelize.DATEONLY,
      },
      ref_lotto_result: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      special_number: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      four_tong: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      three_tong: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      three_up: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      three_tod: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      three_front: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      three_back: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      two_up: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      two_down: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      run_up: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      run_down: {
        type: Sequelize.STRING(100),
        allowNull: true,
      },
      label: {
        type: Sequelize.STRING(100),
        allowNull: true,
        defaultValue: "general",
      },
      amount: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      user_type_share: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      user_type_export_balance: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      user_type_winner_amount: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      user_type_comm: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      user_type_total: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      agent_id: {
        type: Sequelize.INTEGER,
        allowNull: true,
        references: {
          model: {
            tableName: "tb_users",
            key: "id",
          },
        },
        defaultValue: 0,
      },
      agent_type_share: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      agent_type_export_balance: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      agent_type_winner_amount: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      agent_type_comm: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      agent_type_total: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      subagent_id: {
        type: Sequelize.INTEGER,
        allowNull: true,
        references: {
          model: {
            tableName: "tb_users",
            key: "id",
          },
        },
        defaultValue: 0,
      },
      subagent_type_share: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      subagent_type_export_balance: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      subagent_type_winner_amount: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      subagent_type_comm: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      subagent_type_total: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      master_id: {
        type: Sequelize.INTEGER,
        allowNull: true,
        references: {
          model: {
            tableName: "tb_users",
            key: "id",
          },
        },
        defaultValue: 0,
      },
      master_type_share: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      master_type_export_balance: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      master_type_winner_amount: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      master_type_comm: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      master_type_total: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      company_id: {
        type: Sequelize.INTEGER,
        allowNull: true,
        references: {
          model: {
            tableName: "tb_users",
            key: "id",
          },
        },
        defaultValue: 0,
      },
      company_type_share: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      company_type_export_balance: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      company_type_winner_amount: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      company_type_comm: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      company_type_total: {
        type: Sequelize.DECIMAL(10, 2),
        allowNull: true,
        defaultValue: 0,
      },
      created_by: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      updated_by: {
        type: Sequelize.INTEGER,
        allowNull: true,
        defaultValue: 0,
      },
      created_at: {
        allowNull: false,
        type: Sequelize.DATE,
        defaultValue: Sequelize.DataTypes.NOW,
      },
      updated_at: {
        allowNull: false,
        type: Sequelize.DATE,
        defaultValue: Sequelize.DataTypes.NOW,
      },
    });
  },

  down: async (queryInterface, Sequelize) => {
    await queryInterface.dropTable("tb_lotto_gain_lose_temp");
  },
};
