const applyAdminIdentity = () => {
  const identity = window.Associa8AdminIdentity;
  if (!identity) return;

  // The header shows the signed-in person; the organisation is shown in the sidebar.
  const organizationName = identity.organizationName || "Associa8";
  const displayName = identity.accountName || organizationName;
  const role = identity.role || "";
  const roleLabels = {
    super_admin: "Super Admin",
    admin: "Admin",
    zonal_admin: "Zonal Admin",
    subzonal_admin: "Sub-zonal Admin",
  };
  const roleDetails = {
    super_admin: "Organization owner access across organization modules.",
    admin: "Administrator access across organization modules.",
    zonal_admin: "Dashboard and member actions for your assigned zone and its sub-zones.",
    subzonal_admin: "Dashboard and member actions for your assigned sub-zone.",
  };
  const nameParts = displayName.trim().split(/\s+/).filter(Boolean);
  const initials = nameParts.length > 1
    ? `${nameParts[0][0]}${nameParts[nameParts.length - 1][0]}`
    : displayName.slice(0, 2);

  document.querySelectorAll(".user-name").forEach((element) => {
    element.textContent = displayName;
    element.setAttribute("title", `${displayName} · ${organizationName}`);
  });
  document.querySelectorAll(".user-role").forEach((element) => {
    element.textContent = roleLabels[role] || "Administrator";
    element.setAttribute("title", roleDetails[role] || "Your organisation's assigned access level.");
  });
  document.querySelectorAll(".avatar-badge:not(.member-avatar)").forEach((element) => {
    element.textContent = initials.toUpperCase();
    element.setAttribute("aria-label", displayName);
  });
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", applyAdminIdentity, { once: true });
} else {
  applyAdminIdentity();
}
