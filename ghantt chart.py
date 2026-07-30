import matplotlib.pyplot as plt
import matplotlib.dates as mdates
from datetime import datetime, timedelta

# Task data
tasks = [
    ("Analysis", "Define project idea", "2024-12-19", 2),
    ("Analysis", "Create timeline", "2024-12-21", 2),
    ("Analysis", "Identify requirements", "2024-12-23", 2),
    ("Analysis", "Describe constraints", "2024-12-25", 3),
    ("Analysis", "Develop UML use case diagrams", "2024-12-28", 3),
    ("Design", "Create wireframes for UI", "2024-12-31", 5),
    ("Design", "Develop pseudocode", "2025-01-05", 8),
    ("Design", "Plan database structure", "2025-01-13", 4),
    ("Design", "Design Advanced Higher concepts", "2025-01-17", 7),
    ("Implementation", "Implement PHP server-side logic", "2025-01-24", 40),
    ("Implementation", "Set up MySQL database", "2025-01-24", 2),
    ("Implementation", "Develop and validate forms", "2025-01-26", 13),
    ("Implementation", "Build user authentication", "2025-02-08", 13),
    ("Implementation", "Integrate user roles and media queries", "2025-02-21", 12),
    ("Testing/Evaluation", "Complete evaluation report", "2025-03-05", 16),
    ("Testing/Evaluation", "Debug and resolve issues", "2025-03-05", 16),
    ("Testing/Evaluation", "Conduct test cases", "2025-03-05", 8),
    ("Testing/Evaluation", "Validate functional and non-functional requirements", "2025-03-13", 8),
]

# Category colors
category_colors = {
    "Analysis": "lightblue",
    "Design": "lightgreen",
    "Implementation": "lightcoral",
    "Testing/Evaluation": "lightyellow",
}

# Create the plot
fig, ax = plt.subplots(figsize=(12, 6))

# Plot each task
for i, task in enumerate(tasks):
    category, name, start_date, duration = task
    start = datetime.strptime(start_date, "%Y-%m-%d")
    end = start + timedelta(days=duration)
    ax.barh(i, duration, left=start, color=category_colors[category], edgecolor="black",
            label=category if category not in ax.get_legend_handles_labels()[1] else "")
    ax.text(start + timedelta(days=duration / 2), i, f"{duration}", ha="center", va="center", fontsize=9)

# Format the x-axis
ax.xaxis.set_major_formatter(mdates.DateFormatter("%d-%b-%Y"))
ax.xaxis.set_major_locator(mdates.WeekdayLocator(interval=2))
plt.xticks(rotation=45)

# Set y-axis labels to be the task names
ax.set_yticks(range(len(tasks)))
ax.set_yticklabels([task[1] for task in tasks])

# Remove labels and title
ax.set_xlabel("")
ax.set_title("")

# Add legend
ax.legend(title="Phases", loc="upper left", bbox_to_anchor=(1, 1))

# Adjust layout
plt.tight_layout()

# Show the plot
plt.show()
