function handleAction(type, userId) {
  const isApprove = type === "approve";

  Swal.fire({
    title: isApprove ? "Approve User?" : "Reject User?",
    text: `Are you sure you want to ${type} this user request?`,
    icon: isApprove ? "question" : "warning",
    showCancelButton: true,
    confirmButtonColor: isApprove ? "#16a34a" : "#dc2626",
    confirmButtonText: isApprove ? "Yes, Approve" : "Yes, Reject",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (result.isConfirmed) {
      
      if (isApprove) {
        window.location.href = `index.php?page=pending_user&type=approve&user_id=${userId}`;
      } else {
        window.location.href = `index.php?page=pending_user&type=reject&user_id=${userId}`;
      }
    }
  });
}

async function userStatusSection(button, status) {
  const tableBody = document.querySelector("tbody");
 tableBody.innerHTML = `
    <tr>
        <td colspan="8" class="p-10">
            <div class="flex justify-center items-center flex-col gap-3">
                <div class="animate-spin w-10 h-10 border-4 border-gray-300 border-t-blue-500 rounded-full"></div>
                <span class="text-gray-500 font-medium text-sm">Fetching Users...</span>
            </div>
        </td>
    </tr>`;

  document
    .querySelectorAll(".tab-btn")
    .forEach(
      (button) => button.classList.remove("border-b-2", "text-gray-900"),
      button.classList.add("text-gray-400"),
    );

  button.classList.add("border-b-2", "text-gray-900");
  button.classList.remove("text-gray-400");

  try {
    const res = await fetch(`index.php?page=pending_users&status=${status}`);
      const users = await res.json();

    
    tableBody.innerHTML = "";

    if (users.length === 0) {
      tableBody.innerHTML =
        '<tr><td colspan="8" class="p-10 text-center text-gray-400">No users found.</td></tr>';
      return;
    }

    users.forEach((user) => {
      const tableRow = ` <tr class="hover:bg-gray-50">
                                <td class="p-4 text-center">
                                    <span class="font-medium text-gray-900">
                                        ${user.user_id}
                                </td>
                                <td class="p-4 text-center">
                                    <div class="w-10 h-10 rounded-full bg-pink-100 overflow-hidden border border-gray-200">
                                            <img src="https://i.pravatar.cc" alt="avatar">
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="font-medium text-gray-900">
                                        ${user.first_name}
                                        ${user.last_name}
                                    </span>
                                </td>

                                <td class="p-4 text-gray-500">
                                      ${user.email}
                                </td>

                                <td class="p-4 text-center">
                                     ${user.gender}
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-1 rounded text-xs font-bold uppercase">
                                    ${user.role_name}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium ">
                                        <span class="w-1 h-3 rounded-full">
                                        </span> 
                                        ${user.status}
                                    </span>
                                </td>
                                <td class="p-4 relative group">
                                <button class="flex items-center gap-1 bg-gray-800 text-white px-4 py-2 text-xs font-bold rounded shadow-sm hover:bg-black transition-all">
                                    <span class="text-xs">ACTION</span> 
                                    <span class="relative ml-2 w-3 h-3 flex items-center justify-center transition-all">
                                        <i class="fas fa-chevron-down absolute transition-all duration-200 group-hover:opacity-0 group-hover:scale-0"></i>
                                        <i class="fas fa-chevron-up absolute transition-all duration-200 opacity-0 scale-0 group-hover:opacity-100 group-hover:scale-100"></i>
                                    </span>
                                </button>

                  
                                <div class="absolute hidden group-hover:block z-50 mt-1 w-40 bg-white border border-black shadow-[4px_4px_0_rgba(0,0,0,1)] rounded-sm overflow-hidden left-0">
                                    <button onclick="handleAction('approve', ${user.user_id})" class="w-full text-left px-4 py-3 text-xs font-bold text-green-600 hover:bg-green-50 transition-colors cursor-pointer">
                                        <i class="fas fa-check mr-2"></i> APPROVE
                                    </button>
                                    
                                    <div class="border-t border-black"></div>

                                    <button onclick="handleAction('reject', ${user.user_id})" class="w-full text-left px-4 py-3 text-xs font-bold text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                                        <i class="fas fa-times mr-2"></i> REJECT
                                    </button>
                                </div>
                                </td>
                            </tr> `;
      tableBody.insertAdjacentHTML("beforeend", tableRow);
    });
  } catch (error) {
    console.log(error);
  }
}

window.onload = () => {
    const button = document.querySelector(".tab-btn");
  userStatusSection(button, "");
};
