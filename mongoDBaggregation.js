db.task.aggregate([
  {
    $lookup: {
      from: "priority",
      localField: "idPriority",
      foreignField: "idPriority",
      as: "priority",
    },
  },

  {
    $unwind: {
      path: "$priority",
    },
  },

  {
    $lookup: {
      from: "status",
      localField: "idStatus",
      foreignField: "idStatus",
      as: "status",
    },
  },

  {
    $unwind: {
      path: "$status",
    },
  },

  {
    $lookup: {
      from: "impact",
      localField: "idImpact",
      foreignField: "idImpact",
      as: "impact",
    },
  },

  {
    $unwind: {
      path: "$impact",
    },
  },

  {
    $lookup: {
      from: "effort",
      localField: "idEffort",
      foreignField: "idEffort",
      as: "effort",
    },
  },

  {
    $unwind: {
      path: "$effort",
    },
  },

  {
    $project: {
      _id: 0,
      title: 1,
      description: 1,
      createdDate: 1,
      dueDate: 1,
      priority: "$priority.priorityList",
      status: "$status.statusList",
      impact: "$impact.impactList",
      effort: "$effort.effortList",
    },
  },
]);
