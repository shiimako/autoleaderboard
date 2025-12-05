/* eslint-disable no-console */
define(["jquery", "core/ajax", "core/notification"], function (
  $,
  Ajax,
  Notification
) {
  const createRow = (rank, user) => {
    let rankDisplay = rank;
    if (rank === 1) {
      rankDisplay = "🥇";
    }
    if (rank === 2) {
      rankDisplay = "🥈";
    }
    if (rank === 3) {
      rankDisplay = "🥉";
    }

    let time = "-";
    if (user.grade_time && user.grade_time > 0) {
      try {
        time = new Date(user.grade_time * 1000).toLocaleString();
      } catch (e) {
        console.error("Invalid time format:", e);
      }
    }

    return `
            <tr>
                <td class="cell c0">${rankDisplay}</td>
                <td class="cell c1">${user.fullname || "Unknown User"}</td>
                <td class="cell c2">${Math.round(user.total_xp || 0)}</td>
                <td class="cell c3">${Math.round(user.final_grade || 0)}</td>
                <td class="cell c4">${time}</td>
            </tr>
        `;
  };

  const fetchLeaderboard = (courseId, groupId) => {
    console.log("Fetching leaderboard data...", { courseId, groupId });

    Ajax.call([
      {
        methodname: "block_autoleaderboard_get_leaderboard",
        args: { courseid: courseId, groupid: groupId },
        done: function (data) {
          console.log("Data received:", data);

          const tableBody = $("table.generaltable.boxaligncenter tbody");
          if (tableBody.length === 0) {
            console.warn("Leaderboard table not found");
            return;
          }

          if (!data || data.length === 0) {
            tableBody.html(
              '<tr><td colspan="5" class="text-center">No data available</td></tr>'
            );
            return;
          }

          let newHtml = "";
          data.forEach((user, index) => {
            newHtml += createRow(index + 1, user);
          });
          tableBody.html(newHtml);
        },
        fail: function (error) {
          console.error("AJAX error:", error);
          Notification.exception(error);
        },
      },
    ]);
  };

  return {
    init: function (courseId, groupId) {
      console.log("Auto Leaderboard initialized", { courseId, groupId });

      // Tunggu sampai DOM siap
      $(document).ready(function () {
        // Mulai polling setiap 10 detik
        setInterval(function () {
          fetchLeaderboard(courseId, groupId);
        }, 10000);

        console.log("Leaderboard auto-refresh started (10s interval)");
      });
    },
  };
});
