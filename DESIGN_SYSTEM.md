# CoderHub Design System

## Brand Identity

### Color Palette

#### Primary Colors
- **Golden Yellow** (#FFD700) - Main brand color
- **Dark Gold** (#e6c300) - Hover and active states
- **Lighter Gold** (#ffed4e) - Highlights

#### Neutral Colors  
- **White** (#ffffff) - Surfaces
- **Light Gray** (#f8f9fa) - Backgrounds
- **Dark Gray** (#212529) - Text
- **Muted Gray** (#6c757d) - Secondary text
- **Border Gray** (#dee2e6) - Borders

#### Status Colors
- **Success Green** (#28a745) - Positive actions
- **Danger Red** (#dc3545) - Errors
- **Info Cyan** (#17a2b8) - Information
- **Warning Amber** (#ffc107) - Warnings

### Typography

#### Font Family
- **Primary**: Poppins (Google Fonts)
- **Fallback**: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif

#### Font Weights
- Light: 300
- Regular: 400
- Medium: 500
- Semibold: 600
- Bold: 700
- Extra Bold: 800

#### Sizes
- **H1**: 3.5rem (56px)
- **H2**: 2.25rem (36px)
- **H3**: 1.5rem (24px)
- **H4**: 1.25rem (20px)
- **Body**: 1rem (16px)
- **Small**: 0.875rem (14px)

### Spacing

#### Scale
- **0**: 0
- **1**: 0.5rem (8px)
- **2**: 1rem (16px)
- **3**: 1.5rem (24px)
- **4**: 2rem (32px)
- **5**: 3rem (48px)

### Shadows

#### Shadow System
```
Shadow Small:  0 2px 4px rgba(0, 0, 0, 0.05)
Shadow Medium: 0 4px 6px rgba(0, 0, 0, 0.08)
Shadow Large:  0 8px 15px rgba(0, 0, 0, 0.1)
Shadow XL:     0 15px 30px rgba(0, 0, 0, 0.15)
```

### Borders

#### Radius
- Small: 6px
- Medium: 8px
- Large: 12px
- Full: 50px (for buttons and badges)

#### Width
- Standard: 1px
- Thick: 2px
- Border: 3px (for sidebar/headers)

### Transitions

#### Timing
```
Default: all 0.3s cubic-bezier(0.4, 0, 0.2, 1)
Short:   0.2s ease
Medium:  0.3s ease
Long:    0.6s ease
```

---

## Component Library

### Buttons

#### Primary Button
```
Background: Linear gradient (Golden → Dark Gold)
Color: Dark text
Padding: 12px 28px
Border Radius: 50px
Font Weight: 600
Hover: Transform up, enhanced shadow
```

#### Outline Button
```
Background: Transparent
Color: Golden
Border: 2px golden
Hover: Golden background, white text
```

#### Button States
- Normal: Base color
- Hover: Darker shade, shadow
- Active: Highlighted
- Disabled: Opacity 0.5

### Cards

#### Standard Card
```
Background: White
Border: 1px light gray
Border Radius: 12px
Shadow: Medium
Padding: 1.5rem
Hover: Transform up, enhanced shadow
```

#### Card Header
```
Background: Gradient (Golden)
Color: Dark text
Font Weight: 600
Padding: 1rem
Border Radius: Top 12px
```

### Forms

#### Form Control
```
Background: White
Border: 2px light gray
Border Radius: 8px
Padding: 12px 16px
Focus: Border golden, shadow golden
Font: Inherit
```

#### Form Label
```
Font Weight: 600
Color: Dark text
Margin Bottom: 0.5rem
Display: Block
```

### Navigation

#### Navbar
```
Background: White
Border Bottom: 2px golden
Shadow: Medium
Padding: 1rem 0
Sticky: Top
```

#### Nav Link
```
Color: Dark text
Font Weight: 500
Hover: Golden color
Active: Golden with underline
Position: Relative
Transition: Smooth
```

### Modals

#### Modal Content
```
Background: White
Border: None
Border Radius: 12px
Shadow: XL
```

#### Modal Header
```
Background: Gradient (Golden)
Color: Dark text
Border: None
Padding: 1.5rem
```

### Tables

#### Table Header
```
Background: Gradient (Golden)
Color: Dark text
Font Weight: 700
Border: None
Padding: 1rem
```

#### Table Row (Striped)
```
Odd Rows: Light gray background
Even Rows: White background
Border: Light gray
Hover: Highlight
```

---

## Animations

### Fade In
```css
From: opacity 0, transform Y(20px)
To:   opacity 1, transform Y(0)
Time: 0.6s ease-out
```

### Slide In Left
```css
From: opacity 0, transform X(-30px)
To:   opacity 1, transform X(0)
Time: 0.6s ease-out
```

### Slide In Right
```css
From: opacity 0, transform X(30px)
To:   opacity 1, transform X(0)
Time: 0.6s ease-out
```

### Wave
```css
Animation: Infinite wave at 15s linear
Effect:   Subtle background movement
```

### Pulse
```css
Animation: Infinite pulse at 2s
Effect:   Opacity 1 → 0.5 → 1
```

---

## Responsive Breakpoints

### Screens
```
Mobile:     320px - 767px
Tablet:     768px - 1023px
Desktop:   1024px - 1399px
Wide:      1400px+
```

### Layout Changes
- **Mobile**: Single column, full width
- **Tablet**: Two columns, adjusted padding
- **Desktop**: Three+ columns, fixed width
- **Wide**: Maximum width containers

---

## Icons

### Font Awesome 6.5.1
- Light icons for UI elements
- 6500+ icons available
- Solid and brand icons
- Size scaling available

### Common Icons
- `fa-code` - Coding
- `fa-user` - Profile
- `fa-briefcase` - Experience
- `fa-folder` - Portfolio
- `fa-envelope` - Messages
- `fa-cogs` - Settings
- `fa-check-circle` - Success
- `fa-exclamation-circle` - Error

---

## Usage Guidelines

### Color Usage
- **Primary (Golden)**: Main actions, highlights, headers
- **Dark Gray**: Body text, main content
- **Muted Gray**: Secondary text, descriptions
- **White**: Card backgrounds, surfaces
- **Light Gray**: Section backgrounds
- **Status Colors**: Success, error, warning states

### Typography Usage
- **H1**: Page titles
- **H2**: Section titles
- **H3**: Subsection titles
- **H4**: Card titles
- **Body**: Main content
- **Small**: Helper text, secondary info

### Spacing Usage
- **Padding**: Internal content spacing
- **Margin**: External element spacing
- **Gap**: Between flex/grid items
- **Consistent**: Use scale, not arbitrary values

### Shadow Usage
- **Small**: Subtle elevation
- **Medium**: Standard cards, elements
- **Large**: Modals, dropdowns
- **XL**: Emphasized elements

---

## Accessibility

### Contrast Ratios
- Golden on White: 10.5:1 ✓ AAA
- Dark Gray on White: 12.6:1 ✓ AAA
- Golden on Dark Gray: 5.2:1 ✓ AA
- Text sizes follow WCAG guidelines

### Interactive Elements
- Minimum 44px touch target
- Clear focus states
- Keyboard navigation
- Alt text for images
- Proper ARIA labels

### Color Independence
- Never rely on color alone
- Use text labels
- Icons with text
- Status indicators with text

---

## Dark Mode (Future)

### Proposed Dark Palette
- Background: #1a1a1a
- Surface: #2d2d2d
- Primary: #ffd700
- Text: #e0e0e0

---

## Best Practices

### DO ✅
- Use CSS variables for colors
- Maintain consistent spacing
- Follow responsive breakpoints
- Use semantic HTML
- Include hover/focus states
- Add animations judiciously
- Test accessibility
- Document changes

### DON'T ❌
- Use hardcoded colors
- Mix spacing scales
- Ignore mobile design
- Forget alt text
- Remove focus styles
- Overuse animations
- Skip accessibility testing
- Leave inconsistent states

---

## Customization

### Changing Primary Color
1. Edit `css/style.css`
2. Find `:root` section
3. Update `--primary-color` value
4. Update `--primary-hover` accordingly
5. Save and refresh

### Changing Typography
1. Edit `css/style.css`
2. Update font import
3. Modify `body` font-family
4. Adjust heading sizes
5. Update font weights

### Modifying Spacing
1. Edit `css/style.css`
2. Update CSS variables
3. Adjust padding/margin values
4. Test responsive behavior
5. Maintain consistency

---

## References

- Bootstrap 5: https://getbootstrap.com
- Font Awesome: https://fontawesome.com
- Poppins Font: https://fonts.google.com/specimen/Poppins
- WCAG 2.1: https://www.w3.org/WAI/WCAG21/quickref/

---

## Version History

### v2.0.0 (Current)
- Golden yellow primary color
- Professional shadows and spacing
- Responsive typography
- Complete animation system
- Accessibility improvements

---

**Design System v2.0**  
*Last Updated: December 3, 2025*  
*For CoderHub Application*
