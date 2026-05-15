#include <GL/glut.h>
#include <math.h>
#include <stdio.h>
#define DEPTH 4

GLfloat tetrahedron_vertex[][3] = {
    0.0f, 0.0f, 1.0f,
    0.0f, 0.942809f, -0.333333f,
    -0.816497f, -0.471405f, -0.333333f,
    0.816497f, -0.471405f, -0.333333f};
void normalize(GLfloat *v)
{
    GLfloat d = sqrt(v[0] * v[0] + v[1] * v[1] + v[2] * v[2]);
    v[0] /= d;
    v[1] /= d;
    v[2] /= d;
}
void divide_triangle(GLfloat *a, GLfloat *b, GLfloat *c, int depth)
{     if (depth > 0)
    {
        GLfloat ab[3], ac[3], bc[3];
        for (unsigned int i = 0; i < 3; i++)
            ab[i] = a[i] + b[i];
        normalize(ab);
        for (unsigned int i = 0; i < 3; i++)
            ac[i] = a[i] + c[i];
        normalize(ac);
        for (unsigned int i = 0; i < 3; i++)
            bc[i] = b[i] + c[i];
        normalize(bc);
        divide_triangle(a, ab, ac, depth - 1);
        divide_triangle(b, bc, ab, depth - 1);
        divide_triangle(c, ac, bc, depth - 1);
        divide_triangle(ab, bc, ac, depth - 1);
        }
        else
    {
        glBegin(GL_LINE_LOOP);
        glColor3f(0.3, 0.7, 0.5);
        glVertex3fv(a);
         glVertex3fv(b);
         glVertex3fv(c);
         glEnd();
    }
}

void display()
{
    glEnable(GL_CULL_FACE);
    glClearColor(0.0, 0.0, 0.0, 1.0);
    glClear(GL_COLOR_BUFFER_BIT);
    glLoadIdentity();
    gluLookAt(2, 2, 2, 0.0, 0.0, 0.0, -1, -1, 1);
    divide_triangle(tetrahedron_vertex[0], tetrahedron_vertex[2], tetrahedron_vertex[1], DEPTH);
    divide_triangle(tetrahedron_vertex[0], tetrahedron_vertex[3], tetrahedron_vertex[2], DEPTH);
    divide_triangle(tetrahedron_vertex[0], tetrahedron_vertex[1], tetrahedron_vertex[3], DEPTH);
    divide_triangle(tetrahedron_vertex[1], tetrahedron_vertex[2], tetrahedron_vertex[3], DEPTH);
    glutSwapBuffers();
}

void reshape(int w, int h)
{     glViewport(0, 0, (GLsizei)w, (GLsizei)h);
      glMatrixMode(GL_PROJECTION);
    glLoadIdentity();
    gluPerspective(60.0, (GLfloat)w / (GLfloat)h, 1.0, 20.0);
    glMatrixMode(GL_MODELVIEW);
    gluLookAt(2, 2, 2, 0.0, 0.0, 0.0, -1, -1, 1);
    glLoadIdentity();
}
int main(int argc, char **argv)
{     glutInit(&argc, argv);
      glutInitDisplayMode(GLUT_DOUBLE | GLUT_RGB);
      glutInitWindowSize(500, 500);
      glutInitWindowPosition(100, 100);
      glutCreateWindow("sphere");
      glutDisplayFunc(display);
      glutReshapeFunc(reshape);
      glutMainLoop();
       return 0;
}
